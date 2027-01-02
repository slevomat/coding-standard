<?php // lint >= 8.2

class EmptyClass
{
}

class MyException extends \RuntimeException
{

}

final readonly class EmptyReadonlyClass
{
}

class NoSpaceBeforeBrace{}

class MultipleSpacesBeforeBrace   {}

class TabBeforeBrace	{}

class SpaceInsideBraces { }

class NewlineInsideBraces {
}

class EmptyWithImplements implements
	\Countable,
	\Serializable
{
}

class EmptyWithBlockCommentBefore /* comment */
{
}

interface EmptyInterface
{
}

trait EmptyTrait
{
}

enum EmptyEnum
{
}

enum EmptyBackedEnum: string
{
}

$anon = new class
{
};

$anonWithArgs = new class (
	1,
	2,
)
{
};

$anonWithSpaceInside = new class { };

#[SomeAttribute]
class EmptyWithAttribute
{
}
