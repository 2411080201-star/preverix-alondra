"""Prueba contra el servidor real y la cuenta de lectura de este equipo."""
import asyncio
import os
import sys
from pathlib import Path

from dotenv import load_dotenv
from mcp import ClientSession, StdioServerParameters
from mcp.client.stdio import stdio_client
from pymysql import OperationalError

root = Path(__file__).resolve().parents[1]
sys.path.insert(0, str(root / "mcp"))
from servidor import conectar


async def prueba():
    load_dotenv(root / ".env.mcp")
    with conectar() as db, db.cursor() as cur:
        cur.execute("SHOW GRANTS")
        for fila in cur.fetchall():
            print(next(iter(fila.values())).partition(" IDENTIFIED")[0])
        cur.execute("""SELECT COALESCE(c.codigo_demo,CONCAT('C-',c.id_cargo)) codigo
                       FROM cargos c JOIN afirmaciones a ON c.id_cargo=a.id_sujeto_cargo LIMIT 1""")
        codigo = cur.fetchone()["codigo"]
        try:
            db.begin()
            cur.execute("INSERT INTO cargos(titulo_original) VALUES (%s)", ("DEMO-Prueba de permisos",))
        except OperationalError as error:
            if error.args[0] != 1142:
                raise
            print(error)
        else:
            raise AssertionError("La cuenta permite INSERT")
        finally:
            db.rollback()
    params = StdioServerParameters(command=sys.executable, args=[str(root / "mcp/servidor.py")],
                                   env={nombre: valor for nombre, valor in os.environ.items()
                                        if not nombre.startswith("MCP_DB_")})
    async with stdio_client(params) as (reader, writer), ClientSession(reader, writer) as sesion:
        await sesion.initialize()
        print([tool.name for tool in (await sesion.list_tools()).tools])
        for nombre, argumentos in [("buscar_cargos", {"familia": "contratos", "solo_sin_titular": True}),
                                   ("ver_afirmaciones", {"codigo": codigo})]:
            respuesta = await sesion.call_tool(nombre, argumentos)
            if respuesta.isError:
                raise RuntimeError(respuesta.content)
            print(nombre, argumentos, respuesta.structuredContent)
            if nombre == "ver_afirmaciones" and not respuesta.content:
                raise AssertionError("Falta evidencia para el código elegido")


if __name__ == "__main__":
    asyncio.run(prueba())
