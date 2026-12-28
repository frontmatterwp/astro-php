<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2980 {
public static function f2980($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = C2977::f2977($l0, unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1], $l2);
$l0 = $t2;
$t3 = $l1 + 16; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l3 + 40; $t5 = unpack('V', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l1 + 8; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$t7 = $l3 + 32; $t8 = unpack('P', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = C2561::f2561($l1);
C2719::f2719(($l3 + 24) & 0xFFFFFFFF, $l2, 0, 0, ($l3 + 32) & 0xFFFFFFFF, $t9, 1);
$t10 = $l2 + 352; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l3 + 28; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
C1394::f1394(($l3 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t10)[1], 0, 0, 0, $l0, 7, unpack('V', $__astroCompiler_M, $t11)[1]);
$t12 = $l2 + 352; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l3 + 20; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
C1395::f1395(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t12)[1], 0, 0, 12, unpack('V', $__astroCompiler_M, $t13)[1]);
$t14 = $l3 + 12; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l1 = unpack('V', $__astroCompiler_M, $t14)[1];
$__astroCompiler_G0 = ($l3 + 48) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
