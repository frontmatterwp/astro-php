<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10644 {
public static function f10644($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l2 + 8; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C9028::f9028($l1);
C10006::f10006(($l2 + 12) & 0xFFFFFFFF, $l1, 16, 0, $l2);
do {
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) === 4294967294);
if ($t3) { break 1; }
__copy($__astroCompiler_M, $l0, ($l2 + 12) & 0xFFFFFFFF, 36);
C9268::f9268($l2);
break 3;
} while (false);
$t4 = $l2 + 16; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l2 + 20; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C10383::f10383($l2, unpack('V', $__astroCompiler_M, $t4)[1], unpack('g', $__astroCompiler_M, $t5)[1]);
C11460::f11460(($l2 + 12) & 0xFFFFFFFF, $l1);
do {
$t6 = $l2 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = ((unpack('V', $__astroCompiler_M, $t6)[1]) === 4294967295);
if ($t7) { break 1; }
$t8 = $l2 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 12; $t10 = unpack('V', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 4; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l0; $t15 = 4294967294; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
C7422::f7422(($l2 + 12) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t16 = $l2 + 16; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = (unpack('V', $__astroCompiler_M, $t16)[1]); if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = ((unpack('V', $__astroCompiler_M, $t17)[1]) !== 16);
if ($t18) { break 1; }
C7422::f7422(($l2 + 12) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
C11753::f11753(1204335, 40, 1216084);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
