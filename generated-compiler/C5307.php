<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5307 {
public static function f5307($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l1 = 0;
do {
do {
$t0 = $l0;
if ($t0) { break 1; }
$l1 = 4;
break 2;
} while (false);
C73::f73();
$t1 = C69::f69($l0, 4);
$l1 = $t1;
$t2 = $l1;
if ($t2) { break 1; }
C11732::f11732(4, $l0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
