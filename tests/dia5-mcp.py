"""Pruebas stdio del cierre D4 y del auditor D5 con la base principal en lectura."""
import asyncio
from collections import Counter
import json
from pathlib import Path
import sys
from urllib.request import urlopen

from dotenv import load_dotenv
from mcp import ClientSession, StdioServerParameters
from mcp.client.stdio import stdio_client
from pymysql import OperationalError

raiz = Path(__file__).resolve().parents[1]
sys.path.insert(0, str(raiz / "mcp"))
from servidor import conectar


def permisos():
    load_dotenv(raiz / ".env.mcp")
    with conectar() as db, db.cursor() as cur:
        cur.execute("SELECT CURRENT_USER() AS cuenta")
        assert cur.fetchone()["cuenta"] == "mcp_reader@localhost"
        cur.execute("SHOW GRANTS")
        for registro in cur.fetchall():
            grant = next(iter(registro.values()))
            assert grant.startswith(("GRANT SELECT ", "GRANT USAGE ON ")), "Privilegio inesperado"
            assert "WITH GRANT OPTION" not in grant, "Delegación inesperada"
        # Ningún enunciado selecciona filas, incluso si la cuenta estuviera mal configurada.
        for sql in ("INSERT INTO cargos(titulo_original) SELECT 'QA' WHERE FALSE",
                    "UPDATE cargos SET titulo_original=titulo_original WHERE FALSE",
                    "DELETE FROM cargos WHERE FALSE"):
            try:
                cur.execute(sql)
            except OperationalError as error:
                assert error.args[0] == 1142
                print(sql.split()[0], "denegado (1142)")
            else:
                raise AssertionError("Escritura permitida")
            finally:
                db.rollback()


async def comprobar():
    # El SDK hereda solo sus variables básicas del sistema, sin las privadas de la terminal.
    params = StdioServerParameters(command=sys.executable, args=["-B", str(raiz / "mcp/servidor.py")],
                                   env={}, cwd=str(raiz.parent))
    async with stdio_client(params) as (r, w), ClientSession(r, w) as cliente:
        await cliente.initialize()
        nombres = {t.name for t in (await cliente.list_tools()).tools}
        assert nombres == {"buscar_cargos", "ver_afirmaciones", "ver_vacios", "ver_expediente"}

        async def llamar(nombre, args=None):
            respuesta = await cliente.call_tool(nombre, args or {})
            assert not respuesta.isError, f"Falló {nombre}"
            return respuesta.structuredContent

        cargos = (await llamar("buscar_cargos"))["result"]
        unidad = next(c for c in cargos if c["titulo_original"] == "Superintendencia de Contratos")
        assert unidad["simulado"] and unidad["observacion"]
        filtrados = (await llamar("buscar_cargos", {"familia":"contratos","solo_sin_titular":True}))["result"]
        print("Cargos", len(cargos), "contratos sin titular", len(filtrados))
        evidencias = (await llamar("ver_afirmaciones", {"codigo":"DEMO-C001"}))["result"]
        versiones = Counter(e["version_registrada"] for e in evidencias)
        assert versiones["actual"] and versiones["histórica"]
        assert all(e["es_historico"] == (e["version_registrada"] == "histórica") for e in evidencias)
        print("DEMO-C001", dict(versiones))
        datos_unidad = (await llamar("ver_afirmaciones", {"codigo":unidad["codigo"]}))["result"]
        assert any(e["id_afirmacion"] == 174 and e["observacion"] and e["simulado"] for e in datos_unidad)

        auditoria = await llamar("ver_vacios")
        with urlopen("http://127.0.0.1:8000/api/auditoria.php", timeout=10) as http:
            assert auditoria == json.load(http), "Diferencia entre el auditor web y MCP"
        assert len(auditoria["celdas"]) == 9
        print("Auditoría idéntica al mapa", dict(Counter(c["estado"] for c in auditoria["celdas"])))
        ficha = await llamar("ver_expediente")
        assert ficha["cliente"] and ficha["oferta"] and ficha["objetivo"]
        assert [a["paso"] for a in ficha["acciones_r01"]] == list(range(1,7))
        fuentes = ficha["canal_proveedores"]
        assert any(f["oficial_cliente"] and not f["simulado"] and
                   any(c["id_afirmacion"] == 3 for c in f["citas"]) for f in fuentes)
        assert sum(any(c["id_afirmacion"] in (178,180) for c in f["citas"]) for f in fuentes) == 1
        assert any(f["simulado"] and {178,180} <= {c["id_afirmacion"] for c in f["citas"]} for f in fuentes)
        print("Ficha", ficha["cliente"], ficha["ruta"], dict(Counter(a["estado"] for a in ficha["acciones_r01"])))
        print("Canal", [(f["id_fuente"], [c["id_afirmacion"] for c in f["citas"]]) for f in fuentes])


if __name__ == "__main__":
    permisos()
    asyncio.run(comprobar())
