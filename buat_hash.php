<?php
echo "admin: " . password_hash('password', PASSWORD_DEFAULT) . "<br>";
echo "karyawan: " . password_hash('karyawan123', PASSWORD_DEFAULT);