# Docs

RegExpBuilder integrates regular expressions into the programming language, thereby making them easy to read and maintain. Regular Expressions are created by using chained methods and variables such as arrays or strings.

___

## RegExpBuilder

```php
$builder = new RegExpBuilder();
```

All public methods except [getRegExp()](wiki/#getregexp) are chainable.

### find(string)
Alias for then, sounds nicer at the beginning.

```php
$builder
    ->find("Hey, ")
    ->then("where do you go to get ")
    ->eitherFind("juice")
    ->orFind("milk");
```

related: [then()](wiki/#then)

### then(string)
Matches a single occurance of the string.

```php
$builder
    ->startOfLine()
    ->then("Where do you go to get ")
    ->eitherFind("juice")
    ->orFind("milk");
```

### some(array)
Specifies that there is at least one character and that each character must be one of those contained in the array of strings. Each string in the array must be a single character.

```php
$digits = array("3", "7", "8");
$builder
    ->some($digits)
    ->then(".");
```

### maybeSome(array)
The same as ->some(array), except that there may be no characters at all, rather than at least one.

```php
$digits = array("3", "7", "8");
$builder
    ->maybeSome($digits);
```

### maybe(string)
Specifies that the string may or may not occur.

```php
$builder
    ->maybe("milk");
```

### anything()
Specifies that there is zero or more of any character.

```php
$builder
    ->anything();
```

### anythingBut(string)
Specifies that there is zero or more of any character as long as the string of resulting characters does not start with the supplied string.

```php
$builder
    ->anythingBut("milk");
```

### something()
Specifies that there is one or more of any character.

```php
$builder
    ->something();
```

### lineBreak()
Specifies that there is a line break.

```php
$builder
    ->lineBreak();
```

### lineBreaks()
Specifies that there is a line break.

```php
$builder
    ->exactly(2)
    ->lineBreaks();
```

### whitespace()
If used alone, specifies that there is a single whitespace character.

```php
$builder
  ->whitespace();
```

### tab()
Specifies that there is a single tab.

```php
$builder
    ->tab();
```

### tabs()
Specifies that there is a tab.

```php
$builder
    ->exactly(2)
    ->tabs();
```

### digit()
Specifies that there is a single digit.

```php
$builder
    ->digit();
```

### digits()
Specifies that there is a digit.

```php
$builder
    ->exactly(2)
    ->digits();
```

### letter()
Specifies that there is a single letter.

```php
$builder
    ->letter();
```

### letters()
Specifies that there is a letter.

```php
$builder
  ->exactly(2)
  ->letters();
```

### lowerCaseLetter()
Specifies that there is a single lowercase letter.

```php
$builder
  ->lowerCaseLetter();
```

### lowerCaseLetters()
Specifies that there is a lowercase letter.

```php
$builder
  ->exactly(2)
  ->lowerCaseLetters();
```

### upperCaseLetter()
Specifies that there is a single uppercase letter.

```php
$builder
  ->upperCaseLetter();
```

### upperCaseLetters()
Specifies that there is an uppercase letter.

```php
$builder
  ->exactly(2)
  ->upperCaseLetters();
```

### startOfInput()
Matches the start of input.

```php
$builder
  ->startOfInput()
  ->min(1)
  ->of("milk");
```

related: [endOfInput()](wiki/#endofinput)

### startOfLine()
Matches the start of input or start of a line.

```php
$builder
  ->startOfLine()
  ->min(1)
  ->of("milk");
```

related: [endOfLine()](wiki/#endofline)

### endOfInput()
Matches the end of input.

```php
$builder
  ->min(1)
  ->of("milk")
  ->endOfInput();
```

related: [startOfInput()](wiki/#startofinput)

### endOfLine()
Matches the end of input or line.

```php
$builder
  ->min(1)
  ->of("milk")
  ->endOfLine();
```

related: [startOfLine()](wiki/#startofline)

### eitherFind(RegExpBuilder)
Used with or. This method takes a new RegExpBuilder object.

```php
$a = $builder->exactly(1)->of("milk");
$b = $builder->exactly(2)->of("juice");

$builder
  ->eitherFind($a)
  ->orFind($b);
```

related: [orFind(RegExpBuilder)](wiki/#orregexpbuilder)

### orFind(RegExpBuilder)
Used after either. Multiple or methods can be chained together. This method takes a new RegExpBuilder object.

```php
$a = $builder->exactly(1)->of("milk");
$b = $builder->exactly(2)->of("juice");

$builder
  ->eitherFind($a)
  ->orFind($b);
```

related: [eitherFind(RegExpBuilder)](wiki/#eitherregexpbuilder)

### eitherFind(string)
Used with or. This method takes a string.

```php
$builder
  ->eitherFind("milk")
  ->orFind("juice");
```

related: [orFind(string)](wiki/#orstring)

### orFind(string)
Used after either. Multiple or methods can be chained together. This method takes a string.

```php
$builder
  ->eitherFind("milk")
  ->orFind("juice");
```

related: [eitherFind(string)](wiki/#eitherstring)

### neither(RegExpBuilder)
Used with nor. This method takes a new RegExpBuilder object.

```php
$a = $builder->exactly(1)
  ->of("milk");
$b = $builder->exactly(2)
  ->of("juice");

$builder
  ->neither(p1)
  ->nor(p2);
```

related: [nor(RegExpBuilder)](wiki/#norregexpbuilder)

### nor(RegExpBuilder)
Used after neither. Multiple nor methods can be chained together. This method takes a new RegExpBuilder object.

```php
$a = $builder->exactly(1)
  ->of("milk");
$b = $builder->exactly(2)
  ->of("juice");

$builder
  ->neither(p1)
  ->nor(p2);
```

related: [neither(RegExpBuilder)](wiki/#neitherregexpbuilder)

### neither(string)
Used with nor. This method takes a string.

```php
$builder
  ->neither("milk")
  ->nor("juice");
```

related: [nor(string)](wiki/#norstring)

### nor(string)
Used after neither. Multiple nor methods can be chained together. This method takes a string.

```php
$builder
  ->neither("milk")
  ->nor("juice");
```

related: [neither(string)](wiki/#neitherstring)

### exactly(number)
Used to specify the exact number of times a pattern will repeat.

```php
$builder
  ->exactly(1)
  ->of("milk");
```

related: [min(number)](wiki/#minnumber), [max(number)](wiki/#maxnumber)

### min(number)
Used to specify the minimum number of times a pattern will repeat. This method can optionally occur before max()

```php
$builder
  ->min(1)
  ->of("milk");
```

related: [max(number)](wiki/#maxnumber)

### max(number)
Used to specify the maximum number of times a pattern will repeat. This method can optionally occur after min()

```php
$builder
  ->max(1)
  ->of("milk");
```

related: [min(number)](wiki/#minnumber)

### of(string)
Used to match a string.

```php
$builder
  ->exactly(1)
  ->of("milk");
```

related: [from(array)](wiki/#fromarray), [notFrom(array)](wiki/#notfromarray), [like(RegExpBuilder)](wiki/#likeregexpbuilder)

### anyOf(string)
Match one of multiple strings.

```php
$builder
    ->startOfInput()
    ->min(2)->max(5)->letters
    ->anyOf(array(".jpg", ".gif", ".png"));
```

related: [from(array)](wiki/#fromarray), [notFrom(array)](wiki/#notfromarray))

### ofAny()
Used to match any character.

```php
$builder
  ->exactly(1)
  ->ofAny();
```

related: [anything()](wiki/#anything)

### ofGroup(number)
Used to match a previously defined group.

```php
$builder
  ->exactly(3)
  ->of("milk")
  ->asGroup()
  ->exactly(1)
  ->of("juice")
  ->exactly(1)
  ->ofGroup(1);
```

related: [asGroup()](wiki/#asgroup)

### from(array)
Used to match any of the characters contained in the array. It is equivalent to the regular expression [array].

```php
$builder
  ->exactly(3)
  ->from(["p", "q", "r"]);
```

related: [notFrom(array)](wiki/#notfromarray)

### notFrom(array)
Used to match any characters other than those contained in the array. It is equivalent to the regular expression [^array].

```php
$builder
  ->exactly(3)
  ->notFrom(["p", "q", "r"]);
```

related: [from(array)](wiki/#fromarray)

### like(RegExpBuilder)
Used to nest patterns. This method takes a new RegExpBuilder object.

```php
$pattern = $builder->
  ->min(1)
  ->of("milk")
  ->min(2)
  ->of("juice");

$builder
    ->getNew()
    ->exactly(2)
    ->like($pattern);
```

### reluctantly()
Used to specify that the pattern is matched reluctantly. This means that the smallest possible match is found, rather than the largest possible match.

```php
$builder
  ->find("milk")
  ->anything()
  ->reluctantly()
  ->digit();
```

### ahead(RegExpBuilder)
Equivalent to the concept of lookaheads in regular expressions. This method takes a new RegExpBuilder object.

```php
$pattern = $builder
    ->exactly(1)
    ->of("juice");

$builder
    ->getNew()
    ->exactly(1)
    ->of("fruit")
    ->ahead($pattern);
```

related: [notAhead(RegExpBuilder)](wiki/#notaheadregexpbuilder)

### notAhead(RegExpBuilder)
Equivalent to the concept of lookaheads in regular expressions. This method takes a new RegExpBuilder object.

```php
$pattern = $builder
    ->exactly(1)
    ->of("pqr");

$builder
    ->getNew()
    ->exactly(1)
    ->of("milk")
    ->notAhead(pattern);
```

related: [ahead(RegExpBuilder)](wiki/#aheadregexpbuilder)

### asGroup()
Equivalent to the concept of capturing groups in regular expressions.

```php
$regExp = $builder
  ->min(1)
  ->max(3)
  ->of("p")
  ->exactly(1)
  ->of("milk")
  ->asGroup()
  ->exactly(1)
  ->from(["p", "q", "r"])
  ->getRegExp();

$matches = $regExp->exec("pmilkq");
$matches[1] === "milk"; //true
```

related: [ofGroup(number)](wiki/#ofgroupnumber)

### ignoreCase()
Used before calling getRegExp() to ensure that the regular expression ignores case.

```php
$builder
  ->min(1)
  ->max(3)
  ->of("Milk")
  ->ignoreCase()
  ->getRegExp();
```

### multiLine()
Used before calling getRegExp() to set multiline on the regular expression. Normally when start() or end() are called, they refer to the start or end of the input. When multiLine() is called, they refer to the start or end of a line instead.

```php
$builderA
  ->startOfLine()
  ->min(1)
  ->of("milk");

$builderB
  ->min(1)
  ->like($builderA)
  ->multiLine()
  ->getRegExp();
```

### getRegExp()
Once you have finished building your regular expression, getRegExp() should be called to get the actual RegExp object.

```php
$regExp = $builder
  ->min(1)
  ->of("milk")
  ->multiLine()
  ->getRegExp();

$regExp->matches("milk"); //true
```

### append(RegExpBuilder)
Used to append patterns to the end of an existing pattern.

```php
$a = $builder
    ->min(1)
    ->of("fruit");
    
$b = $builder
    ->min(2)
    ->of("juice");

$a->append($b);
```

### optional(RegExpBuilder)
The regular expression in the example below suggests that p1 must occur once, and then p2 might occur once.

```php
$a = $builder
    ->min(1)
    ->of("milk");
$b = $builder
    ->min(2)
    ->of("juice");

$a->optional($b);
```

___

## RegExp

A RegExp Object is returned by the getRegExp() method of the builder.

```php
$regExp = $builder->getRegExp();
```

### matches(string)

Test string against current pattern

```php
$regExp = $builder
    ->find("abc")
    ->getRegExp();

$regExp->matches("abc"); //true
```

### findIn(string)

Execute preg_match return matches

```php
$regExp = $builder
    ->find("abc")
    ->getRegExp();

$matches = $regExp->findIn("abc");
```

### exec(string)

alias for findIn()


### replace(callable)

Replace matches for current pattern

```php
$regExp = $builder
    ->find("abc")
    ->getRegExp();

$matches = $regExp->replace("abcdef", function($match){
    return strtoupper($match);
});

// "ABCdef"
```