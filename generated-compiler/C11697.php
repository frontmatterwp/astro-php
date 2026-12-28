<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11697 {
public static function f11697($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l1 = 0;
$l2 = 0;
$l3 = 0.0;
do {
$l1 = unpack('V', pack('g', $l0))[1];
$l2 = ($l1 >> (23 & 31)) & 255;
$t0 = ($l2 > 149);
if ($t0) { break 1; }
do {
$t1 = ($l2 > 125);
if ($t1) { break 1; }
$s0 = __f32($l0 * (0.0));
return $s0;
} while (false);
do {
do {
$l0 = abs($l0);
$l3 = __f32((__f32((__f32($l0 + (8388608.0))) + (-8388608.0))) - $l0);
$t2 = (((int)(($l3 > (0.5)))) === 0);
if ($t2) { break 1; }
$l0 = __f32((__f32($l0 + $l3)) + (-1.0));
break 2;
} while (false);
$l0 = __f32($l0 + $l3);
$t3 = (((int)(($l3 <= (-0.5)))) === 0);
if ($t3) { break 1; }
$l0 = __f32($l0 + (1.0));
} while (false);
$l0 = ((__s32($l1) < __s32(0))) ? (-$l0) : $l0;
} while (false);
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
