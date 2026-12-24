<?php
namespace AstroPHP\Internal\Generated;
final class C1874 {
public static function f1874($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$l1 = 0;
$l1 = 1;
do {
do {
$t0 = ($l0 < 888);
if ($t0) { break 1; }
$t1 = ($l0 < 262142);
if ($t1) { break 2; }
$t2 = ($l0 === 917505);
if ($t2) { break 1; }
$t3 = ((($l0 + 4294049760) & 0xFFFFFFFF) < 96);
if ($t3) { break 1; }
$t4 = ((($l0 + 4294049536) & 0xFFFFFFFF) < 240);
if ($t4) { break 1; }
$t5 = ((($l0 + 4293984256) & 0xFFFFFFFF) < 65534);
if ($t5) { break 1; }
$l1 = (int)(((($l0 + 4293918720) & 0xFFFFFFFF) < 65534));
} while (false);
$s0 = $l1;
return $s0;
} while (false);
$t6 = C1875::f1875($l0);
return $t6 ^ 1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
