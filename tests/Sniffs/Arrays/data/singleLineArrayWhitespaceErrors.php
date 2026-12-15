<?php

$singleLine = ['a' , 'b',  1, 'c',['d' => '1'     , 2 => 3,     'e']];

$array = [ 1 => 2 ];
$array = [ [1 => 2] ];
$array = [[ 1 => 2 ]];
$array = [ [ 1 => 2 ] ];
$array = [   ];

$multiLine = [
	'first_name' => ['required','string'],
	'email' => [ 'required' , 'email', Rule::unique('users', 'email') ],
	'nested' => [
		'deep' => [1,  2],
	],
];

$multiLine = array(
	'first_name' => array('required','string'),
	'email' => array( 'required' , 'email' ),
);
