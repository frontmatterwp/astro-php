<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9906 {
public static function f9906($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C9793::f9793(($l3 + 8) & 0xFFFFFFFF, 1, 4, 8);
$t0 = $l3 + 24; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 8; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$t3 = $l3 + 16; $t4 = unpack('P', $__astroCompiler_M, $t2)[1]; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
__st64($__astroCompiler_M, $t3, $t4);
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C9028::f9028($l2);
C10004::f10004(($l3 + 28) & 0xFFFFFFFF, $l2, 16, 0, $l3);
$t5 = $l3 + 28; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) !== 4294967294);
if ($t6) { break 2; }
$t7 = $l3 + 32; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$l5 = unpack('P', $__astroCompiler_M, $t7)[1];
do {
$t8 = $l3 + 24; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l4 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l3 + 16; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = ($l4 !== (unpack('V', $__astroCompiler_M, $t9)[1]));
if ($t10) { break 1; }
C10739::f10739(($l3 + 16) & 0xFFFFFFFF);
} while (false);
$t11 = $l3 + 20; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = (((unpack('V', $__astroCompiler_M, $t11)[1]) + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t13 = $l5; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l3 + 24; $t15 = ($l4 + 1) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
C11460::f11460(($l3 + 28) & 0xFFFFFFFF, $l2);
do {
$t16 = $l3 + 28; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = ((unpack('V', $__astroCompiler_M, $t16)[1]) === 4294967295);
if ($t17) { break 1; }
$t18 = $l3 + 24; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l0 + 12; $t20 = unpack('V', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l3 + 16; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$t22 = $l0 + 4; $t23 = unpack('P', $__astroCompiler_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
$t24 = $l0; $t25 = 4294967294; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
C7422::f7422(($l3 + 28) & 0xFFFFFFFF);
break 4;
} while (false);
do {
$t26 = $l3 + 32; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = (unpack('V', $__astroCompiler_M, $t26)[1]); if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = ((unpack('V', $__astroCompiler_M, $t27)[1]) !== 16);
if ($t28) { break 1; }
C7422::f7422(($l3 + 28) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
C11753::f11753(1204335, 40, 1204376);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__copy($__astroCompiler_M, $l0, ($l3 + 28) & 0xFFFFFFFF, 36);
C9284::f9284(($l3 + 16) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
