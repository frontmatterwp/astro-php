<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6971 {
public static function f6971($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l1 = 0;
$l1 = 0;
do {
$t0 = (((($l0 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t0) { break 1; }
$t1 = C6926::f6926($l0);
$l1 = ((int)(($l0 === 36))) | $t1;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
