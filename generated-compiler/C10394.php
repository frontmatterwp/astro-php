<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10394 {
public static function f10394($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l1 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$t0 = $l0 + 16; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 16; $t2 = unpack('P', $__astroCompiler_M, $t0)[1]; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
__st64($__astroCompiler_M, $t1, $t2);
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$t4 = $l1 + 8; $t5 = unpack('P', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$t6 = $l0; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$t7 = $l1; $t8 = unpack('P', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = $l0 + 56; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l0 + 48; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$l2 = ((unpack('V', $__astroCompiler_M, $t9)[1]) << (56 & 63)) | (unpack('P', $__astroCompiler_M, $t10)[1]);
$t11 = $l0 + 24; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l1 + 24; $t13 = $l2 ^ (unpack('P', $__astroCompiler_M, $t11)[1]); if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
C994::f994($l1);
$t14 = $l1 + 16; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$l3 = unpack('P', $__astroCompiler_M, $t14)[1];
$t15 = $l1; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$l4 = unpack('P', $__astroCompiler_M, $t15)[1];
$t16 = $l1 + 8; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$l5 = unpack('P', $__astroCompiler_M, $t16)[1];
$t17 = $l1 + 24; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$l6 = unpack('P', $__astroCompiler_M, $t17)[1];
$__astroCompiler_G0 = ($l1 + 32) & 0xFFFFFFFF;
$l5 = __add64($l6, ($l5 ^ 255));
$t18 = __rotl64($l3, 13);
$l3 = __add64($l3, ($l4 ^ $l2));
$l2 = $t18 ^ $l3;
$l4 = __add64($l5, $l2);
$l2 = $l4 ^ (__rotl64($l2, 17));
$l6 = (__rotl64($l6, 16)) ^ $l5;
$l3 = __add64($l6, (__rotl64($l3, 32)));
$t19 = __rotl64($l2, 13);
$l2 = __add64($l3, $l2);
$l5 = $t19 ^ $l2;
$l3 = (__rotl64($l6, 21)) ^ $l3;
$l6 = __add64($l3, (__rotl64($l4, 32)));
$l4 = __add64($l6, $l5);
$l5 = (__rotl64($l5, 17)) ^ $l4;
$l3 = (__rotl64($l3, 16)) ^ $l6;
$l6 = __add64($l3, (__rotl64($l2, 32)));
$l2 = (__rotl64($l5, 13)) ^ (__add64($l6, $l5));
$l3 = (__rotl64($l3, 21)) ^ $l6;
$l6 = __add64($l3, (__rotl64($l4, 32)));
$t20 = __rotl64($l2, 17);
$l2 = __add64($l6, $l2);
return (($t20 ^ (__rotl64($l2, 32))) ^ (__rotl64(((__rotl64($l3, 16)) ^ $l6), 21))) ^ $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
