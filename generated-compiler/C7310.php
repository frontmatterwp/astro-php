<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7310 {
public static function f7310($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = $l1 + 976; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$l3 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t2 = $l1 + 976; $t3 = $l3; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
$l3 = $l3 & 255;
$t4 = ($l2 >= 28);
if ($t4) { break 2; }
$l2 = ($l1 + (($l3 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t5 = $l2 + 136; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l0 + 24; $t7 = unpack('P', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l2 + 128; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 16; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l2 + 120; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 8; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l2 + 112; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$t15 = $l0; $t16 = unpack('P', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = (($l1 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l0 + 32; $t19 = unpack('V', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
return;
} while (false);
C11753::f11753(1196848, 32, 1197464);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l3, 27, 1197480);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
