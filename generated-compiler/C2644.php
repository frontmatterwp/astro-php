<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2644 {
public static function f2644($l0, $l1, $l2) {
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
do {
$t8 = $l4 + 32; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l1 = ord($__astroCompiler_M[$t8]);
$t9 = ($l1 === 255);
if ($t9) { break 1; }
$t10 = ($l1 !== 3);
if ($t10) { break 2; }
} while (false);
$l3 = ($l4 + 16) & 0xFFFFFFFF;
break 3;
} while (false);
$l3 = $l4;
$t11 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = unpack('V', $__astroCompiler_M, $t11)[1];
if ($t12) { break 2; }
$l2 = 2;
break 3;
} while (false);
C11753::f11753(1094512, 40, 1094552);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t13 = $l0 + 4; $t14 = ($l6 + 28) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0; $t16 = $l3; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l4 + 33; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$t18 = $l0 + 8; $t19 = ord($__astroCompiler_M[$t17]); if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255);
$t20 = $l0 + 9; $t21 = (int)((($l1 & 255) !== 255)); if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255);
$t22 = $l4 + 34; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = $l0 + 10; $t24 = (ord($__astroCompiler_M[$t22])) | ((int)((((($l1 + 4294967294) & 0xFFFFFFFF) & 255) < 253))); if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255);
} while (false);
$t25 = $l0 + 11; $t26 = $l2; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
