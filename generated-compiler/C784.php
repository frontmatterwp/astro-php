<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C784 {
public static function f784($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l2 = 0;
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$l2 = ($l0 + 4294967288) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l0 = $l1;
$t0 = ($l0 === 0);
if ($t0) { break 2; }
$l1 = ($l0 + 4294967288) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$t1 = C723::f723($l2);
$t2 = ($t1 === 0);
if ($t2) { continue 1; }
break;
}
} while (false);
return (int)(($l0 !== 0));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
