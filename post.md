# Refactorización de Disable Comments con Claude Code

Durante más de 20 años trabajando con WordPress, he aprendido que la simplicidad es una virtud que a menudo se pasa por alto. Hoy quiero compartir cómo creé una versión simplificada del plugin "Disable Comments" utilizando Claude Code, y por qué a veces menos es más.

## El problema con la funcionalidad excesiva

"Disable Comments" de WPDeveloper es un excelente plugin. Robusto, completo, con soporte multi-sitio, comandos WP-CLI, configuración por tipos de post, gestión por roles... una herramienta profesional que hace todo lo que necesitas y más.

El problema es que yo, como muchos otros, solo uso dos funciones:

1. Desactivar comentarios en todo el sitio
2. Eliminar comentarios existentes

Cada vez que instalo el plugin, navego por las mismas opciones, marco las mismas casillas, ignoro las mismas características avanzadas. Y esto me llevó a una reflexión: ¿por qué cargar un plugin con decenas de opciones cuando solo necesito dos?

## La realidad de los comentarios en 2025

Seamos honestos: los comentarios en blogs están prácticamente muertos. El spam se volvió inmanejable, las conversaciones se trasladaron a redes sociales, y mantener un sistema de comentarios activo requiere más esfuerzo del que vale la pena para la mayoría de los sitios.

La decisión no es *si* desactivar comentarios, sino *cuándo* hacerlo. Y cuando lo haces, no necesitas configuraciones complejas. Necesitas un interruptor que diga "apagar todo" y un botón que diga "eliminar todo". Así de simple.

## Probando Claude Code

Decidí usar este proyecto como prueba de fuego para Claude Code. Quería ver qué tan bien podía ayudarme un asistente de IA a refactorizar código existente, mantener la funcionalidad esencial, y eliminar todo lo superfluo.

El proceso fue revelador. Claude Code no solo entendió la estructura del plugin original, sino que pudo:

- Identificar las funciones críticas que debían mantenerse
- Eliminar código relacionado con características avanzadas innecesarias
- Mantener la compatibilidad con WordPress
- Respetar las mejores prácticas de seguridad
- Documentar correctamente la atribución y licencia GPL

## Lo que quedó y lo que se fue

### Características que mantuve:

- Desactivar comentarios globalmente en todo el sitio
- Eliminar todos los comentarios existentes de la base de datos
- Bloquear comentarios vía XML-RPC
- Bloquear comentarios vía REST API
- Ocultar elementos relacionados con comentarios del admin
- Desactivar feeds de comentarios y pingbacks

### Características que eliminé:

- Soporte multi-sitio / network
- Desactivación selectiva por tipo de post
- Comandos WP-CLI
- Setup Wizard
- Configuración por roles de usuario
- Eliminación selectiva de comentarios por tipo
- Configuración avanzada de avatares

El resultado: un plugin que hace exactamente lo que necesito, con menos código, menos archivos, y una interfaz más directa.

## Estructura simplificada

La refactorización incluyó organizar mejor los archivos:

- Movimos templates de `/views/partials/` directamente a `/views/`
- Eliminamos funciones redundantes de menús y herramientas
- Consolidamos enlaces en la página de plugins
- Actualizamos la documentación para reflejar claramente que es una obra derivada

Todo el código se mantuvo funcional, pero la arquitectura es más limpia.

## Atribución y licencia

Es fundamental ser claro: este plugin es una **obra derivada** de "Disable Comments" v2.6.0 por WPDeveloper. No estoy reinventando la rueda ni apropiándome de trabajo ajeno.

El código original está bajo licencia GPL-3.0+, que explícitamente permite modificación y redistribución. Mi versión hereda esa misma licencia y da todo el crédito a los autores originales en:

- La cabecera del plugin
- El archivo README.txt
- La documentación

Si necesitas las características avanzadas del plugin original, deberías usar [la versión completa de WPDeveloper](https://wordpress.org/plugins/disable-comments/). Mi versión es solo para quienes, como yo, buscan simplicidad.

## Lo simple debe mantenerse simple

Esta es la lección que quiero compartir: no todos los proyectos necesitan todas las características. A veces, crear una versión reducida y enfocada es la mejor solución.

En una época donde:
- El spam de comentarios es desenfrenado
- Los Captchas frustran a usuarios reales
- Las conversaciones suceden en redes sociales
- Mantener comentarios requiere moderación constante

...la mayoría de los sitios no necesita un sistema de gestión de comentarios complejo. Necesitan un botón de apagado. Y ese botón debería ser tan simple como sea posible.

## Cómo usar SG Disable Comments

El plugin está disponible en GitHub para cualquiera que lo necesite:

**Repositorio:** [github.com/santosguerra/sg-disable-comments](https://github.com/santosguerra/sg-disable-comments)

### Instalación:

1. Descarga el plugin desde el repositorio
2. Súbelo a `/wp-content/plugins/`
3. Actívalo desde el menú de Plugins
4. Ve a Ajustes → Disable Comments
5. Marca "Disable Comments Everywhere"
6. (Opcional) Usa "Delete Comments" para eliminar comentarios existentes
7. Guarda cambios

Eso es todo. No hay wizards, no hay configuraciones por post-type, no hay opciones de red. Solo dos funciones, ejecutadas de forma simple y efectiva.

## Conclusión

Esta refactorización me enseñó dos cosas:

1. **Claude Code es una herramienta poderosa** para trabajar con código existente, siempre que le des instrucciones claras y revises su trabajo.

2. **La simplicidad requiere disciplina**. Es tentador agregar "solo una función más", pero mantener el enfoque en lo esencial es lo que hace que un plugin simple sea realmente útil.

Si eres de los que solo necesita desactivar comentarios sin complicaciones, prueba esta versión. Si necesitas configuración avanzada, el plugin original de WPDeveloper sigue siendo la mejor opción.

A veces, hacer las cosas bien significa resistir la tentación de hacerlas complicadas.

---

**Santos Guerra**
20+ años desarrollando para WordPress
[santosguerra.com](https://santosguerra.com)
