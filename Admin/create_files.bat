@echo off
echo Creating admin folder...
if not exist admin mkdir admin

echo Creating admin PHP files...

REM Create get_users.php
copy nul admin\get_users.php

REM Create get_stats.php
copy nul admin\get_stats.php

REM Create add_user.php
copy nul admin\add_user.php

REM Create update_user.php
copy nul admin\update_user.php

REM Create delete_user.php
copy nul admin\delete_user.php

REM Create get_user.php
copy nul admin\get_user.php

REM Create get_analyses.php
copy nul admin\get_analyses.php

REM Create delete_analysis.php
copy nul admin\delete_analysis.php

echo Done! Now paste the PHP code into each file.
pause