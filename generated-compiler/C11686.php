<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11686 {
public static function f11686($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l2 = 0;
$l3 = 0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
do {
$l0 = abs($l0);
$l1 = abs($l1);
$l2 = (int)(((unpack('V', pack('g', $l0))[1]) < (unpack('V', pack('g', $l1))[1])));
$l4 = ($l2) ? $l0 : $l1;
$l3 = unpack('V', pack('g', $l4))[1];
$t0 = ($l3 === 2139095040);
if ($t0) { break 1; }
do {
do {
$l5 = ($l2) ? $l1 : $l0;
$l2 = unpack('V', pack('g', $l5))[1];
$t1 = ($l2 > 2139095039);
if ($t1) { break 1; }
$t2 = ($l3 === 0);
if ($t2) { break 1; }
$t3 = ((($l2 - $l3) & 0xFFFFFFFF) < 209715200);
if ($t3) { break 2; }
} while (false);
$s0 = __f32($l0 + $l1);
return $s0;
} while (false);
do {
do {
$t4 = ($l2 < 1568669696);
if ($t4) { break 1; }
$l4 = __f32($l4 * (8.077935669463161E-28));
$l5 = __f32($l5 * (8.077935669463161E-28));
$l0 = 1.2379400392853803E+27;
break 2;
} while (false);
$l0 = 1.0;
$t5 = ($l3 > 562036735);
if ($t5) { break 1; }
$l4 = __f32($l4 * (1.2379400392853803E+27));
$l5 = __f32($l5 * (1.2379400392853803E+27));
$l0 = 8.077935669463161E-28;
} while (false);
$l6 = $l5;
$t6 = $l6 * $l6;
$l6 = $l4;
$l4 = __f32($l0 * (__f32(sqrt((__f32(($t6 + ($l6 * $l6))))))));
} while (false);
return $l4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
