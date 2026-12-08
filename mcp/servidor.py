"""Directorio PREVERIX. El transporte stdio reserva stdout para MCP."""
import os
from pathlib import Path

import pymysql
from dotenv import load_dotenv
from mcp.server.fastmcp import FastMCP

servidor = FastMCP("PREVERIX")


def conectar():
    usuario = os.getenv("MCP_DB_USER", "mcp_reader")
    if usuario != "mcp_reader":
        raise ValueError("Se requiere la cuenta exclusiva mcp_reader")
    password = os.getenv("MCP_DB_PASSWORD")
    if not password:
        raise ValueError("Configura MCP_DB_PASSWORD en el archivo local .env.mcp")
    return pymysql.connect(host=os.getenv("MCP_DB_HOST", "127.0.0.1"),
                           port=int(os.getenv("MCP_DB_PORT", "3306")),
                           database=os.getenv("MCP_DB_NAME", "preverix_db"),
                           user=usuario, password=password,
                           charset="utf8mb4", connect_timeout=5,
                           cursorclass=pymysql.cursors.DictCursor)


@servidor.tool()
def buscar_cargos(familia: str = "", nivel: str = "", solo_sin_titular: bool = False) -> list[dict]:
    """Busca cargos por familia y nivel. Puede limitarse a cargos sin vínculo actual."""
    sql = """
        SELECT COALESCE(c.codigo_demo,CONCAT('C-',c.id_cargo)) codigo,
               c.titulo_original,c.traduccion_es,c.estado_vigencia,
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


@servidor.tool()
def ver_afirmaciones(codigo: str) -> list[dict]:
    """Consulta evidencia y fechas por código de cargo o persona."""
    with conectar() as db, db.cursor() as cur:
        cur.execute("""
            SELECT a.id_afirmacion,a.atributo,a.valor,a.estado_evidencia,a.estado_vigencia,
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


if __name__ == "__main__":
    load_dotenv(Path(__file__).resolve().parents[1] / ".env.mcp")
    servidor.run(transport="stdio")
