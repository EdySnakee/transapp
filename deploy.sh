#!/bin/bash
# Wrapper ejecutable para el despliegue FTP de Translúcido (transapp)
python3 "$(dirname "$0")/deploy.py" "$@"
