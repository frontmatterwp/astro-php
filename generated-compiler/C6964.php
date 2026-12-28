<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6964 {
public static function f6964($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l1 = 0;
$l1 = 0;
do {
$t0 = (((($l0 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t0) { break 1; }
$t1 = C6925::f6925($l0);
$l1 = ((int)(($l0 === 95))) | (((int)(($l0 === 36))) | $t1);
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
