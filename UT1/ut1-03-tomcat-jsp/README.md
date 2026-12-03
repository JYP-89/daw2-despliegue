# UT1-03 · Servidor de aplicaciones Tomcat (JSP)

```bash
docker compose up -d
```

Abrir en el navegador: http://localhost:8103

| Servicio | Contenedor | Imagen |
|---|---|---|
| `web` | `desp-ut1-03-web` | tomcat:10.1-jdk17-corretto |

`src/` se monta como `webapps/` de Tomcat; `src/ROOT/index.jsp` es la página raíz.

## Capturas

Sin capturas: esta práctica no aparece en la documentación de la UT1 (solo recoge las prácticas 0 y 1).
