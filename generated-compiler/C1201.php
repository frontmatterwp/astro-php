<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1201 {
public static function f1201($l0) {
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
$t5 = __rotl64($l2, 21);
$l2 = __add64($l2, (__rotl64($l4, 32)));
$l5 = $t5 ^ $l2;
$l3 = (__rotl64($l3, 13)) ^ $l4;
$l1 = __add64($l1, $l3);
$l4 = __add64($l5, (__rotl64($l1, 32)));
$l5 = (__rotl64($l5, 16)) ^ $l4;
$l1 = $l1 ^ (__rotl64($l3, 17));
$l2 = __add64($l2, $l1);
$l3 = __add64($l5, (__rotl64($l2, 32)));
$l5 = (__rotl64($l5, 21)) ^ $l3;
$l1 = (__rotl64($l1, 13)) ^ $l2;
$l2 = __add64($l4, $l1);
$l4 = __add64($l5, (__rotl64($l2, 32)));
$l5 = (__rotl64($l5, 16)) ^ $l4;
$l1 = (__rotl64($l1, 17)) ^ $l2;
$l2 = __add64($l3, $l1);
$l3 = __add64($l5, (__rotl64($l2, 32)));
$t6 = $l0; $t7 = $l3; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l0 + 24; $t9 = (__rotl64($l5, 21)) ^ $l3; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$l1 = (__rotl64($l1, 13)) ^ $l2;
$t10 = __rotl64($l1, 17);
$l1 = __add64($l4, $l1);
$t11 = $l0 + 16; $t12 = $t10 ^ $l1; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$t13 = $l0 + 8; $t14 = __rotl64($l1, 32); if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
