"""Directorio PREVERIX. El transporte stdio reserva stdout para MCP."""
import json
import os
import shutil
import subprocess
from pathlib import Path
from typing import Any

import pymysql
from dotenv import load_dotenv
from mcp.server.fastmcp import FastMCP
from mcp.types import ToolAnnotations

servidor = FastMCP("PREVERIX")
lectura = ToolAnnotations(readOnlyHint=True, destructiveHint=False)


def configuracion_lector():
    usuario = os.getenv("MCP_DB_USER", "mcp_reader")
    if usuario != "mcp_reader":
        raise ValueError("Se requiere la cuenta exclusiva mcp_reader")
    password = os.getenv("MCP_DB_PASSWORD")
    if not password:
        raise ValueError("Configura MCP_DB_PASSWORD en el archivo local .env.mcp")
    return dict(host=os.getenv("MCP_DB_HOST", "127.0.0.1"),
                port=int(os.getenv("MCP_DB_PORT", "3306")),
                database=os.getenv("MCP_DB_NAME", "preverix_db"),
                user=usuario, password=password)


def conectar():
    return pymysql.connect(**configuracion_lector(),
                           charset="utf8mb4", connect_timeout=5,
                           cursorclass=pymysql.cursors.DictCursor)


@servidor.tool(annotations=lectura)
def buscar_cargos(familia: str = "", nivel: str = "", solo_sin_titular: bool = False) -> list[dict]:
    """Busca cargos por familia y nivel. Puede limitarse a cargos sin vínculo actual."""
    sql = """
        SELECT COALESCE(c.codigo_demo,CONCAT('C-',c.id_cargo)) codigo,
               c.titulo_original,c.traduccion_es,c.estado_vigencia,c.es_simulado AS simulado,
               CASE WHEN c.titulo_original='Superintendencia de Contratos'
                    THEN 'Denominación de unidad. El título personal requiere verificación.' END AS observacion,
               (SELECT a.estado_evidencia FROM afirmaciones a LEFT JOIN vinculos ve ON ve.id_vinculo=a.id_sujeto_vinculo
                WHERE (a.id_sujeto_cargo=c.id_cargo OR ve.id_cargo=c.id_cargo) AND a.es_historico=0 ORDER BY (a.atributo='titulo') DESC,a.id_afirmacion DESC LIMIT 1) estado
        FROM cargos c WHERE (%s='' OR c.familia_funcional=%s OR EXISTS
          (SELECT 1 FROM afirmaciones a WHERE a.id_sujeto_cargo=c.id_cargo AND a.es_historico=0
           AND a.atributo='familia' AND a.valor=%s))
          AND (%s='' OR c.nivel=%s OR EXISTS (SELECT 1 FROM afirmaciones an WHERE an.id_sujeto_cargo=c.id_cargo
          AND an.es_historico=0 AND an.atributo='nivel' AND an.valor=%s)) AND (%s=0 OR NOT EXISTS
          (SELECT 1 FROM vinculos v WHERE v.id_cargo=c.id_cargo AND
          (v.fecha_inicio IS NULL OR v.fecha_inicio<=CURRENT_DATE) AND
          (v.fecha_fin IS NULL OR v.fecha_fin>=CURRENT_DATE))) ORDER BY c.id_cargo"""
    with conectar() as db, db.cursor() as cur:
        cur.execute(sql, (familia, familia, familia, nivel, nivel, nivel, solo_sin_titular))
        return list(cur.fetchall())


@servidor.tool(annotations=lectura)
def ver_afirmaciones(codigo: str) -> list[dict]:
    """Consulta evidencia y fechas por código de cargo o persona."""
    with conectar() as db, db.cursor() as cur:
        cur.execute("""
            SELECT a.id_afirmacion,a.atributo,a.valor,a.estado_evidencia,a.estado_vigencia,
                   a.id_afirmacion_raiz,a.version,a.es_historico,
                   IF(a.es_historico,'histórica','actual') AS version_registrada,
                   a.estado_evidencia_original,a.estado_evidencia='EV-7' AS atestada,
                   (f.es_simulada OR COALESCE(c.es_simulado,0) OR COALESCE(p.es_simulada,0)) AS simulado,
                   CASE WHEN a.atributo='titulo' AND a.valor='Superintendencia de Contratos'
                        THEN 'Denominación de unidad. El título personal requiere verificación.' END AS observacion,
                   COALESCE(f.codigo_demo,f.url_referencia) fuente,
                   CAST(f.fecha_dato AS CHAR) fecha_dato,CAST(f.fecha_consulta AS CHAR) fecha_consulta,
                   d.texto_literal,d.idioma,d.traduccion_es
            FROM afirmaciones a JOIN fuentes f ON f.id_fuente=a.id_fuente_principal
            LEFT JOIN vinculos v ON v.id_vinculo=a.id_sujeto_vinculo
            LEFT JOIN cargos c ON c.id_cargo=COALESCE(a.id_sujeto_cargo,v.id_cargo)
            LEFT JOIN personas p ON p.id_persona=COALESCE(a.id_sujeto_persona,v.id_persona)
            LEFT JOIN extraccion_detalles d ON d.id_afirmacion=a.id_afirmacion
            WHERE COALESCE(c.codigo_demo,CONCAT('C-',c.id_cargo))=%s OR p.id_demo=%s
            ORDER BY a.id_afirmacion""", (codigo, codigo))
        return list(cur.fetchall())


@servidor.tool(annotations=lectura)
def ver_vacios() -> dict[str, Any]:
    """Audita las nueve celdas con la misma clasificación, versiones y tareas del mapa."""
    php = shutil.which("php") or r"C:\xampp\php\php.exe"
    proceso = subprocess.run(
        [php, "-d", "display_errors=0", str(Path(__file__).with_name("auditoria.php"))],
        input=json.dumps(configuracion_lector()), capture_output=True, encoding="utf-8", timeout=20)
    if proceso.returncode:
        raise RuntimeError("No se pudo leer la auditoría con la cuenta MCP.")
    return json.loads(proceso.stdout)


@servidor.tool(annotations=lectura)
def ver_expediente() -> dict[str, Any]:
    """Ficha, objetivos, seis hitos R01 y registro de proveedores. Distingue la fuente oficial de las simuladas."""
    with conectar() as db, db.cursor() as cur:
        cur.execute("""SELECT cliente_objetivo AS cliente,descripcion_oferta AS oferta,ruta_activa AS ruta,
                       IF(ruta_activa='R01',objetivo_r01,objetivo_r00) AS objetivo,objetivo_r00,objetivo_r01
                       FROM expedientes WHERE id_expediente=1""")
        ficha = cur.fetchone()
        if ficha is None:
            raise ValueError("No hay expediente registrado.")
        cur.execute("""SELECT id_accion,paso,descripcion,estado FROM acciones
                       WHERE id_expediente=1 AND origen='manual' AND paso BETWEEN 1 AND 6
                       ORDER BY paso,id_accion""")
        ficha["acciones_r01"] = list(cur.fetchall())
        cur.execute("""SELECT a.id_afirmacion,a.valor,a.estado_evidencia_original,a.estado_vigencia,
                       d.texto_literal,f.id_fuente,f.url_referencia,f.codigo_demo,f.es_simulada,
                       f.es_oficial_cliente,CAST(f.fecha_consulta AS CHAR) AS fecha_consulta,
                       CAST(f.fecha_dato AS CHAR) AS fecha_dato
                       FROM afirmaciones a JOIN fuentes f ON f.id_fuente=a.id_fuente_principal
                       LEFT JOIN extraccion_detalles d ON d.id_afirmacion=a.id_afirmacion
                       WHERE a.id_sujeto_organizacion=1 AND a.es_historico=0
                       AND a.atributo IN ('canal','canal_oficial')
                       AND LOWER(TRIM(a.valor)) IN ('registro para proveedores','portal de proveedores',
                           'portal de proveedores de la compañía')
                       ORDER BY f.es_oficial_cliente DESC,f.id_fuente,a.id_afirmacion""")
        fuentes = {}
        for fila in cur.fetchall():
            fuente = fuentes.setdefault(fila["id_fuente"], {
                "id_fuente": fila["id_fuente"], "referencia": fila["url_referencia"],
                "codigo": fila["codigo_demo"], "simulado": bool(fila["es_simulada"]),
                "oficial_cliente": bool(fila["es_oficial_cliente"]),
                "fecha_consulta": fila["fecha_consulta"], "fecha_dato": fila["fecha_dato"], "citas": []})
            fuente["citas"].append({k: fila[k] for k in (
                "id_afirmacion", "valor", "estado_evidencia_original", "estado_vigencia", "texto_literal")})
        ficha["canal_proveedores"] = list(fuentes.values())
        return ficha


if __name__ == "__main__":
    load_dotenv(Path(__file__).resolve().parents[1] / ".env.mcp")
    servidor.run(transport="stdio")
