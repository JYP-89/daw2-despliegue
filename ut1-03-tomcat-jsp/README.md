# UT1-03 · Servidor de aplicaciones Tomcat (JSP)

```bash
docker compose up -d
```

Abrir en el navegador: http://localhost:8103

| Servicio | Contenedor | Imagen |
|---|---|---|
| `app` | `desp-ut1-03-web` | tomcat:10.1-jdk17-corretto |

`src/` se monta como `webapps/` de Tomcat; `src/ROOT/index.jsp` es la página raíz.
