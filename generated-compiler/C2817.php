<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2817 {
public static function f2817($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($l2 + 8) & 0xFFFFFFFF;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$l2 = (0 - $l4) & 0xFFFFFFFF;
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
$l6 = (0 - $l5) & 0xFFFFFFFF;
$l1 = ($l5 + $l4) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l6 === $l2);
if ($t2) { break 2; }
do {
do {
$l4 = ($l1 + $l6) & 0xFFFFFFFF;
$t3 = $l4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ((unpack('V', $__astroCompiler_M, $t3)[1]) === 4294967295);
if ($t4) { break 1; }
$t5 = C1207::f1207($l4, $l3);
$l4 = $t5;
$t6 = $l4;
if ($t6) { break 2; }
} while (false);
$l2 = ($l2 + 88) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967208) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t7 = $l4 + 33; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = $l0 + 8; $t9 = ord($__astroCompiler_M[$t7]); if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255);
$t10 = $l0; $t11 = ($l4 + 16) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$l1 = ($l1 - $l5) & 0xFFFFFFFF;
$t12 = $l0 + 4; $t13 = ($l1 + 28) & 0xFFFFFFFF; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = (($l1 + 84) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = $l0 + 11; $t16 = ord($__astroCompiler_M[$t14]); if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255);
$t17 = $l4 + 32; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l1 = ord($__astroCompiler_M[$t17]);
$t18 = $l0 + 9; $t19 = (int)(($l1 !== 255)); if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255);
$t20 = $l4 + 34; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = $l0 + 10; $t22 = (ord($__astroCompiler_M[$t20])) | ((int)((((($l1 + 4294967294) & 0xFFFFFFFF) & 255) < 253))); if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255);
return;
} while (false);
C11753::f11753(1094512, 40, 1094552);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
