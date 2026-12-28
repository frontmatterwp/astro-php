<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C257 {
public static function f257($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l3 = 0;
$l4 = 0;
$l3 = 1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l4 = $l0;
$t0 = ($l4 === $l1);
if ($t0) { break 2; }
do {
$t1 = $l3 & 1;
if ($t1) { break 1; }
$t2 = C7378::f7378($l2, 1081542, 2);
$t3 = $t2;
if ($t3) { break 3; }
} while (false);
$l3 = 0;
$l0 = ($l4 + 20) & 0xFFFFFFFF;
$t4 = C258::f258(($l0 + 4294967276) & 0xFFFFFFFF, $l2);
$t5 = ($t4 === 0);
if ($t5) { continue 1; }
break;
}
} while (false);
return (int)(($l4 !== $l1));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
