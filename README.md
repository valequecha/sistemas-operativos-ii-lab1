# Laboratorio #1 - Sistemas Operativos II

Este proyecto corresponde al laboratorio de contenedores de Sistemas Operativos II.

## Arquitectura

El entorno utiliza Docker Compose para levantar los siguientes servicios:

- MariaDB como base de datos.
- Web1 con Apache y PHP.
- Web2 con Apache y PHP.
- HAProxy como balanceador de carga HTTP.
- Red Docker privada tipo bridge.

## Servicios


| Servicio | Descripción | Puerto |
|---|---|---|
| mariadb | Base de datos MariaDB | 3306 interno |
| web1 | Servidor Apache/PHP 1 | 80 interno |
| web2 | Servidor Apache/PHP 2 | 80 interno |
| haproxy | Balanceador de carga | localhost:90 |

## Ejecución

Construir y levantar los contenedores:

```bash
docker compose up --build -d
