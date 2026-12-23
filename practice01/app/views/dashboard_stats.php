<?php


function getDashboardStats($pdo)
{
    $one = fn($sql) => $pdo->query($sql)->fetchColumn();
    $today = "FROM visits WHERE DATE(created_at) = CURDATE()";

    $stats['visitors'] = $one("SELECT COUNT(DISTINCT session_id) $today");
    $stats['views'] = $one("SELECT COUNT(*) $today");
    $stats['yesterday'] = $one("SELECT COUNT(DISTINCT session_id) FROM visits WHERE DATE(created_at) = CURDATE() - INTERVAL 1 DAY");
    $stats['online'] = $one("SELECT COUNT(DISTINCT session_id) FROM visits WHERE created_at > NOW() - INTERVAL 5 MINUTE");
    //DISTINCT оставляет только уникальные значения, повторы убираются.
    $logged = $one("SELECT COUNT(DISTINCT session_id) $today AND user_id IS NOT NULL");
    $stats['logged'] = $stats['visitors'] ? min(100, round($logged / $stats['visitors'] * 100)) : 0;
    $stats['users'] = $one("SELECT COUNT(*) FROM users");

    $stats['pages'] = $pdo->query("SELECT page, COUNT(*) AS cnt FROM visits GROUP BY page ORDER BY cnt DESC LIMIT 6")->fetchAll();
    $stats['hours'] = $pdo->query("SELECT HOUR(created_at) AS h, COUNT(*) AS views, COUNT(DISTINCT session_id) AS visitors $today GROUP BY h ORDER BY h")->fetchAll();
    $stats['latest'] = $pdo->query("SELECT title, price FROM products ORDER BY id DESC LIMIT 5")->fetchAll();
    $stats['statuses'] = $pdo->query("SELECT users.name, MAX(visits.created_at) > NOW() - INTERVAL 5 MINUTE AS online
        FROM users LEFT JOIN visits ON visits.user_id = users.id
        GROUP BY users.id, users.name ORDER BY online DESC LIMIT 8")->fetchAll();

    return $stats;
}