#!/bin/bash

read -p "Enter the database name (will also be used for file/folder name): " name


# Dump the database with that name
mysqldump -u admin -padmin "$name" > "${name}.sql"

echo "Sql File Created: ${name}.sql"
