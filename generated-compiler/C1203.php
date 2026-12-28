<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1203 {
public static function f1203($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l2 + 64; $t1 = 0; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
__st64($__astroCompiler_M, $t0, $t1);
$t2 = $l2 + 72; $t3 = 0; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
$t4 = $l0 + 8; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$l3 = unpack('P', $__astroCompiler_M, $t4)[1];
$t5 = $l2 + 56; $t6 = $l3; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__st64($__astroCompiler_M, $t5, $t6);
$t7 = $l0; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$l4 = unpack('P', $__astroCompiler_M, $t7)[1];
$t8 = $l2 + 48; $t9 = $l4; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$t10 = $l2 + 40; $t11 = $l3 ^ 8387220255154660723; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l2 + 32; $t13 = $l3 ^ 7237128888997146477; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l2 + 24; $t15 = $l4 ^ 7816392313619706465; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l2 + 16; $t17 = $l4 ^ 8317987319222330741; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$t18 = $l1; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l1 + 4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
C2625::f2625(($l2 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t18)[1], unpack('V', $__astroCompiler_M, $t19)[1]);
$t20 = $l2 + 15; $t21 = 255; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255);
C2625::f2625(($l2 + 16) & 0xFFFFFFFF, ($l2 + 15) & 0xFFFFFFFF, 1);
$t22 = $l2 + 72; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = $l2 + 64; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$l5 = ((unpack('V', $__astroCompiler_M, $t22)[1]) << (56 & 63)) | (unpack('P', $__astroCompiler_M, $t23)[1]);
$t24 = $l2 + 40; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$t25 = $l2 + 40; $t26 = $l5 ^ (unpack('P', $__astroCompiler_M, $t24)[1]); if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
C994::f994(($l2 + 16) & 0xFFFFFFFF);
$t27 = $l2 + 32; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$l3 = unpack('P', $__astroCompiler_M, $t27)[1];
$t28 = $l2 + 16; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
$l6 = unpack('P', $__astroCompiler_M, $t28)[1];
$t29 = $l2 + 24; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$l7 = unpack('P', $__astroCompiler_M, $t29)[1];
$t30 = $l2 + 40; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$l4 = unpack('P', $__astroCompiler_M, $t30)[1];
$__astroCompiler_G0 = ($l2 + 80) & 0xFFFFFFFF;
$l7 = __add64($l4, ($l7 ^ 255));
$t31 = __rotl64($l3, 13);
$l3 = __add64($l3, ($l6 ^ $l5));
$l5 = $t31 ^ $l3;
$l6 = __add64($l7, $l5);
$l5 = $l6 ^ (__rotl64($l5, 17));
$l4 = (__rotl64($l4, 16)) ^ $l7;
$l3 = __add64($l4, (__rotl64($l3, 32)));
$t32 = __rotl64($l5, 13);
$l5 = __add64($l3, $l5);
$l7 = $t32 ^ $l5;
$l3 = (__rotl64($l4, 21)) ^ $l3;
$l4 = __add64($l3, (__rotl64($l6, 32)));
$l6 = __add64($l4, $l7);
$l7 = (__rotl64($l7, 17)) ^ $l6;
$l3 = (__rotl64($l3, 16)) ^ $l4;
$l4 = __add64($l3, (__rotl64($l5, 32)));
$l5 = (__rotl64($l7, 13)) ^ (__add64($l4, $l7));
$l3 = (__rotl64($l3, 21)) ^ $l4;
$l4 = __add64($l3, (__rotl64($l6, 32)));
$t33 = __rotl64($l5, 17);
$l5 = __add64($l4, $l5);
return (($t33 ^ (__rotl64($l5, 32))) ^ (__rotl64(((__rotl64($l3, 16)) ^ $l4), 21))) ^ $l5;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
