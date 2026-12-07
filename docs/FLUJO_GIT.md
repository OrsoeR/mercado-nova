# Flujo de trabajo con Git – Mercado Nova

Este documento describe cómo trabaja el equipo con Git y GitHub en el repositorio
https://github.com/OrsoeR/mercado-nova

## 1. Ramas del repositorio

| Rama | Propósito |
|---|---|
| `main` | Rama estable. Recibe los cambios por medio de pull requests revisados. |
| `ci-cd` | Rama conectada a Railway. Cada push que pasa el CI se despliega en producción. |
| `mini-proyecto-2` | Entrega del mini proyecto anterior. |
| `ci-pruebas-automaticas` | Rama de trabajo de pruebas y documentación de CI. |
| `docs/<nombre>` | Ramas personales de documentación de cada integrante. |

Regla del equipo: **nadie hace commit ni push directo a `ci-cd`**, porque esa rama es producción.

## 2. Configuración inicial (una sola vez)

```bash
git clone https://github.com/OrsoeR/mercado-nova.git
cd mercado-nova
git config user.name "Nombre Apellido"
git config user.email "correo-de-la-cuenta-de-github"
```

El correo debe ser el mismo de la cuenta de GitHub; si no, los commits no se asocian al perfil.

## 3. Ciclo de trabajo

1. Actualizar `main`: `git checkout main` y `git pull`.
2. Crear una rama de trabajo: `git checkout -b docs/mi-cambio`.
3. Revisar los cambios: `git status` y `git diff`.
4. Guardar los cambios: `git add ruta/del/archivo.md` y `git commit -m "Describe qué se cambió"`.
5. Subir la rama: `git push -u origin docs/mi-cambio`.
6. Abrir un **pull request** en GitHub con base `main`.
7. Esperar a que el check **Laravel CI** termine en verde.
8. Hacer el merge con **Create a merge commit** (no "Squash"), para conservar los commits de cada integrante.

## 4. Buenas prácticas

- Un commit por cambio lógico.
- Mensajes en español, en presente y descriptivos (por ejemplo, "Agrega pruebas de login"). Evitar mensajes como `update`, `cambios` o `prueba`.
- Hacer `git pull` antes de empezar a trabajar.
- Usar `git add <archivo>` en lugar de `git add .` para no subir archivos por error.
- Nunca subir el archivo `.env` ni contraseñas o llaves.

## 5. Comandos útiles

| Comando | Para qué sirve |
|---|---|
| `git log --oneline --graph --all` | Ver el historial de todas las ramas |
| `git branch -a` | Ver ramas locales y remotas |
| `git shortlog -sn --no-merges` | Contar commits por integrante |
| `git restore <archivo>` | Descartar cambios no guardados de un archivo |
| `git fetch origin` | Traer cambios del remoto sin mezclarlos |