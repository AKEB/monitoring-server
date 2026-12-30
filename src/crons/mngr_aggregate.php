<?php
require_once("../autoload.php");
$mngr = new \MNGR(3600, '1024M');
\MonitoringLogsAggregate::archiveCompletedDays(time());
