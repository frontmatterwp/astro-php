<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11668 {
public static function f11668($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
do {
$t0 = ((int)(($l1 == $l1))) & ((int)(($l0 == $l0)));
if ($t0) { break 1; }
$s0 = __f32($l0 + $l1);
return $s0;
} while (false);
do {
$l2 = unpack('V', pack('g', $l1))[1];
$t1 = ($l2 !== 1065353216);
if ($t1) { break 1; }
$t2 = C11669::f11669($l0);
$s0 = $t2;
return $s0;
} while (false);
$l3 = ($l2 >> (30 & 31)) & 2;
$l4 = unpack('V', pack('g', $l0))[1];
$l5 = $l3 | ($l4 >> (31 & 31));
do {
do {
do {
do {
do {
do {
do {
$l4 = $l4 & 2147483647;
$t3 = $l4;
if ($t3) { break 1; }
$l6 = $l0;
$t4 = $l5;
if ($t4 === 0) { break 6; } elseif ($t4 === 1) { break 6; } elseif ($t4 === 2) { break 2; } elseif ($t4 === 3) { break 3; } else { break 6; }
} while (false);
$l2 = $l2 & 2147483647;
$t5 = ($l2 === 2139095040);
if ($t5) { break 4; }
$t6 = $l2;
if ($t6) { break 3; }
$s0 = __copysign((1.5707963705062866), $l0);
return $s0;
} while (false);
$s0 = 3.1415927410125732;
return $s0;
} while (false);
$s0 = -3.1415927410125732;
return $s0;
} while (false);
do {
do {
$t7 = ($l4 === 2139095040);
if ($t7) { break 1; }
$t8 = ((($l2 + 218103808) & 0xFFFFFFFF) >= $l4);
if ($t8) { break 2; }
} while (false);
$s0 = __copysign((1.5707963705062866), $l0);
return $s0;
} while (false);
do {
do {
$t9 = ($l3 === 0);
if ($t9) { break 1; }
$l6 = 0.0;
$t10 = ((($l4 + 218103808) & 0xFFFFFFFF) < $l2);
if ($t10) { break 2; }
} while (false);
$t11 = C11669::f11669(abs((__f32(__fdiv($l0, $l1)))));
$l6 = $t11;
} while (false);
do {
do {
do {
$t12 = $l5;
if ($t12 === 0) { break 5; } elseif ($t12 === 1) { break 1; } elseif ($t12 === 2) { break 2; } elseif ($t12 === 3) { break 3; } else { break 5; }
} while (false);
$s0 = -$l6;
return $s0;
} while (false);
$s0 = __f32((3.1415927410125732) - (__f32($l6 + (8.742277657347586E-8))));
return $s0;
} while (false);
$s0 = __f32((__f32($l6 + (8.742277657347586E-8))) + (-3.1415927410125732));
return $s0;
} while (false);
$t13 = ($l4 === 2139095040);
if ($t13) { break 2; }
$t14 = (($l5 << (2 & 31)) & 0xFFFFFFFF) + 1239388; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l6 = unpack('g', $__astroCompiler_M, $t14)[1];
} while (false);
$s0 = $l6;
return $s0;
} while (false);
$t15 = (($l5 << (2 & 31)) & 0xFFFFFFFF) + 1239372; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
return unpack('g', $__astroCompiler_M, $t15)[1];
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
