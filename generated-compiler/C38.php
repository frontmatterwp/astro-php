<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C38 {
public static function f38($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0.0;
$l2 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = unpack('V', $__astroCompiler_M, $t0)[1];
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
C5155::f5155(($l2 + 8) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF, unpack('P', $__astroCompiler_M, $t2)[1]);
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l2 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l2 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C11382::f11382(unpack('V', $__astroCompiler_M, $t3)[1], unpack('V', $__astroCompiler_M, $t4)[1], unpack('V', $__astroCompiler_M, $t5)[1]);
$t6 = $l2 + 72; $t7 = 255; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
$t8 = C8::f8(($l2 + 72) & 0xFFFFFFFF);
$l0 = $t8;
break 3;
} while (false);
$t9 = $l0 + 8; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
C5154::f5154(($l2 + 16) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF, unpack('P', $__astroCompiler_M, $t9)[1]);
$t10 = $l1; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l2 + 16; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l2 + 20; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
C11382::f11382(unpack('V', $__astroCompiler_M, $t10)[1], unpack('V', $__astroCompiler_M, $t11)[1], unpack('V', $__astroCompiler_M, $t12)[1]);
$t13 = $l2 + 72; $t14 = 255; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255);
$t15 = C8::f8(($l2 + 72) & 0xFFFFFFFF);
$l0 = $t15;
break 2;
} while (false);
do {
$t16 = $l0 + 8; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$l3 = unpack('e', $__astroCompiler_M, $t16)[1];
$t17 = __ltu64(-9007199254740993, ((unpack('q', pack('e', $l3))[1]) << (1 & 63)));
if ($t17) { break 1; }
C5157::f5157(($l2 + 24) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF, $l3);
$t18 = $l1; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l2 + 24; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = $l2 + 28; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
C11382::f11382(unpack('V', $__astroCompiler_M, $t18)[1], unpack('V', $__astroCompiler_M, $t19)[1], unpack('V', $__astroCompiler_M, $t20)[1]);
$t21 = $l2 + 72; $t22 = 255; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255);
$t23 = C8::f8(($l2 + 72) & 0xFFFFFFFF);
$l0 = $t23;
break 2;
} while (false);
C43::f43(($l2 + 32) & 0xFFFFFFFF, $l1);
$t24 = C8::f8(($l2 + 32) & 0xFFFFFFFF);
$l0 = $t24;
} while (false);
$__astroCompiler_G0 = ($l2 + 80) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
