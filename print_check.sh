#!/bin/sh

pgrep -u apache -fl print_epics.sh

if [ $? = 0 ]; then
    echo "Process is already running."
else
    sh print_epics.sh
fi