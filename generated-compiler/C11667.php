<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11667 {
public static function f11667($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l1 = 0.0;
$l2 = 0;
$l3 = 0.0;
do {
$l1 = abs($l0);
$l2 = unpack('V', pack('g', $l1))[1];
$t0 = ($l2 < 1065353216);
if ($t0) { break 1; }
do {
$t1 = ($l2 !== 1065353216);
if ($t1) { break 1; }
$s0 = __f32((($l0 * (1.5707963267948966)) + (7.52316384526264E-37)));
return $s0;
} while (false);
$s0 = __f32(__fdiv((0.0), (__f32($l0 - $l0))));
return $s0;
} while (false);
do {
do {
$t2 = ($l2 > 1056964607);
if ($t2) { break 1; }
$t3 = ((($l2 + 4286578688) & 0xFFFFFFFF) < 956301312);
if ($t3) { break 2; }
$l1 = __f32($l0 * $l0);
$s0 = __f32((__f32($l0 * (__f32(__fdiv((__f32($l1 * (__f32((__f32($l1 * (__f32((__f32($l1 * (-0.008656363002955914))) + (-0.04274342209100723))))) + (0.16666586697101593))))), (__f32((__f32($l1 * (-0.7066296339035034))) + (1.0)))))))) + $l0);
return $s0;
} while (false);
$l1 = __f32((__f32((1.0) - $l1)) * (0.5));
$l3 = sqrt($l1);
$l3 = ($l3 * ((__f32(__fdiv((__f32($l1 * (__f32((__f32($l1 * (__f32((__f32($l1 * (-0.008656363002955914))) + (-0.04274342209100723))))) + (0.16666586697101593))))), (__f32((__f32($l1 * (-0.7066296339035034))) + (1.0)))))))) + $l3;
$l1 = __f32(((1.5707963267948966) - ($l3 + $l3)));
$l0 = ((__s32((unpack('V', pack('g', $l0))[1])) < __s32(0))) ? (-$l1) : $l1;
} while (false);
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
