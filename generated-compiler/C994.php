<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C994 {
public static function f994($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$t0 = $l0 + 24; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('P', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$t2 = __rotl64($l1, 16);
$l1 = __add64($l1, (unpack('P', $__astroCompiler_M, $t1)[1]));
$l2 = $t2 ^ $l1;
$t3 = $l0 + 16; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('P', $__astroCompiler_M, $t3)[1];
$t4 = $l0; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$l4 = __add64($l3, (unpack('P', $__astroCompiler_M, $t4)[1]));
$l5 = __add64($l2, (__rotl64($l4, 32)));
$t5 = $l0; $t6 = $l5; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__st64($__astroCompiler_M, $t5, $t6);
$t7 = $l0 + 24; $t8 = (__rotl64($l2, 21)) ^ $l5; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$l2 = (__rotl64($l3, 13)) ^ $l4;
$l1 = __add64($l1, $l2);
$t9 = $l0 + 16; $t10 = $l1 ^ (__rotl64($l2, 17)); if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l0 + 8; $t12 = __rotl64($l1, 32); if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
