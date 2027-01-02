<?php // lint >= 8.2

class EmptyClass {}

class MyException extends \RuntimeException {}

final readonly class EmptyReadonlyClass {}

abstract class EmptyAbstractClass {}

class EmptyWithImplements implements
	\Countable,
	\Serializable {}

class EmptyWithTrailingComment {} // marker

class EmptyWithBlockCommentBefore /* comment */ {}

class EmptyWithLineCommentBefore // comment
{
}

class EmptyWithLineCommentBeforeAndEmptyBraces // comment
{}

class ClassWithComment
{
	// intentionally empty
}

class ClassWithBlockComment { /* marker */ }

class ClassWithDocComment
{
	/** @todo */
}

class ClassWithMethod
{
	public function foo(): void {}
}

class ClassWithProperty
{
	public int $bar;
}

class ClassWithConstant
{
	public const BAZ = 1;
}

interface EmptyInterface {}

trait EmptyTrait {}

enum EmptyEnum {}

enum EmptyBackedEnum: string {}

$anon = new class {};

$anonWithArgs = new class (1, 2) {};

$anonWithParent = new class extends \stdClass implements \Countable {};

$anonWithComment = new class {
	// comment
};

$anonWithMultiLineImplements = new class implements
	\Countable,
	\Serializable {};

#[SomeAttribute]
class EmptyWithAttribute {}
