<?php

function earlyExit(bool $condition, array $ids): void
{
	if (!$condition) {
		return;
	}

	execute('
            SELECT *
              FROM users
		WHERE id = 1
        ');
	execute("UPDATE users
    SET name = 'a	b'
  WHERE id = {$ids[0]}");
	execute('a	b');
	load(<<<YAML
        services:
            logger:
        	    class: {$ids[0]}
        YAML);
	load(<<<'JSON'
		{
		    "key":	"value"
		}
		JSON);
}

function uselessElse(bool $condition, string $query): string
{
	if ($condition) {
		return '';
	}

	$query .= '
    LIMIT 1
';

	return $query;
}

function stringsDifferentOnlyInTabsAndSpaces(bool $condition): void
{
	execute('SELECT 1
    FROM dual');

	if (!$condition) {
		return;
	}

	execute('SELECT 1
	FROM dual');
}
