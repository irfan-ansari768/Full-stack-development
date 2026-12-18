<?php
session_start();
if (isset($_SESSION['username'])) {
    echo "Hello again, " . htmlspecialchars($_SESSION['username']);
} else {
    echo "No active session.";
}
