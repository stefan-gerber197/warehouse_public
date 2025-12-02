<?php 
/*                               *\
 * MANDATORY PERMISSION SETTINGS *
 * page_permissions roles:       *
 * 1: Admin                      *
 * 2: Manager                    *
 * 3: Employee                   *
 * These 2 lines must be present *
 * at the start of every file    *
\* for now.                      */

$page_permissions = [1,2,3,4]; #Allowing Admin, Manager, Employee
include('page_access.php');

#Removing session variables
session_unset();
header("Location: index.php");

?>
