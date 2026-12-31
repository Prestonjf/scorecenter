<?php

declare(strict_types=1);

define('PAGEROWS', 15); // rows per page

$totalResults = 0;
$totalPages = 1;
$resultStart = 0;
$resultEnd = 0;
$pageCount = 1;

// Load Header
function paginationHeader($results)
{
    $totalResults = sizeof($results);
    $totalPages = ceil(($totalResults) / PAGEROWS);
    if (($_SESSION['resultsPage'] ?? null) == null) {
        $_SESSION['resultsPage'] = 1;
    }
    $resultStart = (($_SESSION['resultsPage'] ?? null) - 1) * PAGEROWS;
    $resultStart = $resultStart + 1;
    $resultEnd = ((($_SESSION['resultsPage'] ?? null) - 1) * PAGEROWS) + PAGEROWS;
    if ($totalPages == 1) {
        $resultEnd = $totalResults;
    }
    $pageCount = 1;

    if ($totalResults == 0) {
        $resultStart = 0;
        $resultEnd = 0;
        $totalPages = 1;
    }



    echo '<input type="hidden" id="selectedPage" value="' . $pageCount . '" >';
    echo '';
    echo '<div style="font-size: 13px;"><div style="width: 20%; border-bottom:1px solid #eee; float: left;">Results: <b><span id="pageStartId">' . ($resultStart) . '</span></b> to <b><span id="pageEndId">' . ($resultEnd) . '</span></b> of <b>' . $totalResults . '</b></div>';
    echo '<div id="pagesId" style="width: 80%; border-bottom:1px solid #eee; float: right; text-align:right;">Page: ';
    echo ' <a href="javascript:void(0)" onclick="loadPage(\'first\',\'' . $totalResults . '\',\'' . $totalPages . '\')">|<</a> ';
    echo ' <a href="javascript:void(0)" onclick="loadPage(\'previous\',\'' . $totalResults . '\',\'' . $totalPages . '\')"><</a> ';
    while ($pageCount <= $totalPages) {
        if (($_SESSION['resultsPage'] ?? null) == $pageCount) {
            echo '<b><u>' . $pageCount . '</u></b> ';
        } else {
            echo '<a href="javascript:void(0)" onclick="loadPage(\'' . $pageCount . '\',\'' . $totalResults . '\',\'' . $totalPages . '\')">' . $pageCount . '</a> ';
        }
        $pageCount++;
    }
    echo ' <a href="javascript:void(0)" onclick="loadPage(\'next\',\'' . $totalResults . '\',\'' . $totalPages . '\')">></a> ';
    echo ' <a href="javascript:void(0)" onclick="loadPage(\'last\',\'' . $totalResults . '\',\'' . $totalPages . '\')">>|</a> ';
    echo '</div></div>';
    echo '';
}

// Load Footer
function paginationFooter($results)
{
    $totalResults = sizeof($results);
    $totalPages = ceil(($totalResults) / PAGEROWS);
    if (($_SESSION['resultsPage'] ?? null) == null) {
        $_SESSION['resultsPage'] = 1;
    }
    $resultStart = (($_SESSION['resultsPage'] ?? null) - 1) * PAGEROWS;
    $resultStart = $resultStart + 1;
    $resultEnd = ((($_SESSION['resultsPage'] ?? null) - 1) * PAGEROWS) + PAGEROWS;
    if ($totalPages == 1) {
        $resultEnd = $totalResults;
    }
    $pageCount = 1;

    if ($totalResults == 0) {
        $resultStart = 0;
        $resultEnd = 0;
        $totalPages = 1;
    }

    echo '<div style="font-size: 13px;"><div style="width: 20%; border-top:1px solid #eee; float: left;">Results: <b><span id="pageStartId2">' . ($resultStart) . '</span></b> to <b><span id="pageEndId2">' . ($resultEnd) . '</span></b> of <b>' . $totalResults . '</b></div>';
    echo '<div id="pagesId2" style="width: 80%; border-top:1px solid #eee; float: right; text-align:right;">Page: ';
    echo ' <a href="javascript:void(0)" onclick="loadPage(\'first\',\'' . $totalResults . '\',\'' . $totalPages . '\')">|<</a> ';
    echo ' <a href="javascript:void(0)" onclick="loadPage(\'previous\',\'' . $totalResults . '\',\'' . $totalPages . '\')"><</a> ';
    while ($pageCount <= $totalPages) {
        if (($_SESSION['resultsPage'] ?? null) == $pageCount) {
            echo '<b><u>' . $pageCount . '</u></b> ';
        } else {
            echo '<a href="javascript:void(0)" onclick="loadPage(\'' . $pageCount . '\',\'' . $totalResults . '\',\'' . $totalPages . '\')">' . $pageCount . '</a> ';
        }
        $pageCount++;
    }
    echo ' <a href="javascript:void(0)" onclick="loadPage(\'next\',\'' . $totalResults . '\',\'' . $totalPages . '\')">></a> ';
    echo ' <a href="javascript:void(0)" onclick="loadPage(\'last\',\'' . $totalResults . '\',\'' . $totalPages . '\')">>|</a> ';
    echo '</div></div><br /><br />';
}

// Load Page Row
function paginationRow($index)
{
    $currentPage = ceil(($index + 1) / PAGEROWS);
    echo '<tr id="resultPageRow' . $index . '" style="display: ';
    if (($_SESSION['resultsPage'] ?? null) == $currentPage) {
        echo '';
    } else {
        echo 'none';
    } echo '">';
}
