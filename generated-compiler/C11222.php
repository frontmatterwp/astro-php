<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11222 {
public static function f11222($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0.0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = 0;
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = unpack('V', $__astroCompiler_M, $t0)[1];
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 5; } elseif ($t1 === 3) { break 3; } elseif ($t1 === 4) { break 4; } else { break 1; }
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C9779::f9779($l2, unpack('V', $__astroCompiler_M, $t2)[1]);
$t3 = $l2 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('g', $__astroCompiler_M, $t3)[1];
$t4 = $l2; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = unpack('V', $__astroCompiler_M, $t4)[1];
break 4;
} while (false);
C9782::f9782(($l2 + 8) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$l3 = 1;
$t5 = $l2 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l4 = unpack('g', $__astroCompiler_M, $t5)[1];
break 3;
} while (false);
$t6 = $l1 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C11222::f11222(($l2 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t6)[1]);
$t7 = $l2 + 16; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = ((unpack('V', $__astroCompiler_M, $t7)[1]) !== 1);
if ($t8) { break 2; }
$t9 = $l2 + 20; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l1 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l4 = unpack('g', $__astroCompiler_M, $t10)[1];
$l4 = __f32((unpack('g', $__astroCompiler_M, $t9)[1]) * ((($l4 == (0.0))) ? (__copysign((0.0), $l4)) : ((($l4 != $l4)) ? (NAN) : (__copysign((1.0), $l4)))));
$l3 = 1;
break 2;
} while (false);
$t11 = $l1 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
C11223::f11223(($l2 + 24) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t11)[1]);
$t12 = $l2 + 28; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l4 = unpack('g', $__astroCompiler_M, $t12)[1];
$t13 = $l2 + 24; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l3 = unpack('V', $__astroCompiler_M, $t13)[1];
} while (false);
$t14 = $l0 + 4; $t15 = $l4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
__stb($__astroCompiler_M, $t14, pack('g', $t15));
$t16 = $l0; $t17 = $l3; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
