<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11670 {
public static function f11670($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l1 = 0;
$l2 = 0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
do {
$l1 = (unpack('V', pack('g', $l0))[1]) & 2147483647;
$t0 = ($l1 < 2139095040);
if ($t0) { break 1; }
$s0 = __f32($l0 + $l0);
return $s0;
} while (false);
$l2 = 709958130;
do {
do {
do {
$t1 = ($l1 <= 8388607);
if ($t1) { break 1; }
$l3 = $l0;
break 2;
} while (false);
$t2 = ($l1 === 0);
if ($t2) { break 2; }
$l3 = __f32($l0 * (16777216.0));
$l1 = (unpack('V', pack('g', $l3))[1]) & 2147483647;
$l2 = 642849266;
} while (false);
$l4 = $l0;
$l5 = $l4 + $l4;
$l6 = (__copysign((unpack('g', pack('V', (((__divu($l1, 3)) + $l2) & 0xFFFFFFFF)))[1]), $l3));
$l7 = ($l6 * $l6) * $l6;
$l6 = __fdiv((($l5 + $l7) * $l6), ($l7 + ($l7 + $l4)));
$t3 = $l6;
$l6 = $l6 * ($l6 * $l6);
$l0 = __f32((__fdiv(($t3 * ($l5 + $l6)), ($l6 + ($l6 + $l4)))));
} while (false);
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
