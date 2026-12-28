<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2643 {
public static function f2643($l0, $l1, $l2) {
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
do {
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
$l6 = ($l1 - $l5) & 0xFFFFFFFF;
$t7 = (($l6 + 84) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l2 = ord($__astroCompiler_M[$t7]);
do {
$t8 = $l4 + 32; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l1 = ord($__astroCompiler_M[$t8]);
$t9 = ($l1 === 3);
if ($t9) { break 1; }
$l3 = ($l4 + 16) & 0xFFFFFFFF;
break 3;
} while (false);
$l3 = $l4;
$t10 = $l4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = unpack('V', $__astroCompiler_M, $t10)[1];
if ($t11) { break 2; }
$l2 = 2;
break 3;
} while (false);
C11753::f11753(1094512, 40, 1094552);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t12 = $l0 + 4; $t13 = ($l6 + 28) & 0xFFFFFFFF; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0; $t15 = $l3; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l4 + 33; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = $l0 + 8; $t18 = ord($__astroCompiler_M[$t16]); if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255);
$t19 = $l0 + 9; $t20 = (int)((($l1 & 255) !== 255)); if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255);
$t21 = $l4 + 34; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$t22 = $l0 + 10; $t23 = (ord($__astroCompiler_M[$t21])) | ((int)((((($l1 + 4294967294) & 0xFFFFFFFF) & 255) < 253))); if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255);
} while (false);
$t24 = $l0 + 11; $t25 = $l2; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
