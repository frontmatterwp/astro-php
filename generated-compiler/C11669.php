<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11669 {
public static function f11669($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0.0;
$l2 = 0.0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0;
$l6 = 0;
do {
do {
$l1 = abs($l0);
$l5 = unpack('V', pack('g', $l1))[1];
$t0 = ($l5 < 1283457024);
if ($t0) { break 1; }
$t1 = ($l0 != $l0);
if ($t1) { break 2; }
$s0 = __copysign((1.570796251296997), $l0);
return $s0;
} while (false);
do {
do {
$t2 = ($l5 > 1054867455);
if ($t2) { break 1; }
$l6 = 4294967295;
$l1 = $l0;
$t3 = ($l5 >= 964689920);
if ($t3) { break 2; }
break 3;
} while (false);
do {
$t4 = ($l5 > 1066926079);
if ($t4) { break 1; }
do {
$t5 = ($l5 > 1060110335);
if ($t5) { break 1; }
$l1 = __f32(__fdiv((__f32((__f32($l1 + $l1)) + (-1.0))), (__f32($l1 + (2.0)))));
$l6 = 0;
break 3;
} while (false);
$l1 = __f32(__fdiv((__f32($l1 + (-1.0))), (__f32($l1 + (1.0)))));
$l6 = 1;
break 2;
} while (false);
do {
$t6 = ($l5 > 1075576831);
if ($t6) { break 1; }
$l1 = __f32(__fdiv((__f32($l1 + (-1.5))), (__f32((__f32($l1 * (1.5))) + (1.0)))));
$l6 = 2;
break 2;
} while (false);
$l1 = __f32(__fdiv((-1.0), $l1));
$l6 = 3;
} while (false);
$l2 = __f32($l1 * $l1);
$l3 = __f32($l2 * $l2);
$l4 = __f32($l3 * (__f32((__f32($l3 * (-0.106480173766613))) + (-0.19999158382415771))));
$l3 = __f32($l2 * (__f32((__f32($l3 * (__f32((__f32($l3 * (0.06168760731816292))) + (0.14253635704517365))))) + (0.333333283662796))));
do {
$t7 = ($l5 > 1054867455);
if ($t7) { break 1; }
$s0 = __f32($l1 - (__f32($l1 * (__f32($l4 + $l3)))));
return $s0;
} while (false);
$l5 = ($l6 << (2 & 31)) & 0xFFFFFFFF;
$t8 = $l5 + 1239408; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l5 + 1239424; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l1 = __f32((unpack('g', $__astroCompiler_M, $t8)[1]) - (__f32((__f32((__f32($l1 * (__f32($l4 + $l3)))) - (unpack('g', $__astroCompiler_M, $t9)[1]))) - $l1)));
$l0 = ((__s32((unpack('V', pack('g', $l0))[1])) < __s32(0))) ? (-$l1) : $l1;
} while (false);
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
