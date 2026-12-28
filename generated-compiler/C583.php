<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C583 {
public static function f583($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l7 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l7;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
do {
do {
do {
$t0 = ($l1 < 33);
if ($t0) { break 1; }
do {
$t1 = ($l4 !== 4294967295);
if ($t1) { break 1; }
C324::f324($l0, $l1, $l2, $l3, 1, $l6);
break 3;
} while (false);
$l8 = $l1 >> (3 & 31);
$l9 = ($l0 + (__mul32($l8, 196))) & 0xFFFFFFFF;
$l10 = ($l0 + (__mul32($l8, 112))) & 0xFFFFFFFF;
do {
$t2 = ($l1 < 64);
if ($t2) { break 1; }
$t3 = C567::f567($l0, $l10, $l9, $l8, $l6);
$l8 = $t3;
break 4;
} while (false);
$l8 = $l0;
$t4 = $l0 + 16; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l11 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l10 + 16; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l12 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l0 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l13 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l10 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l14 = unpack('V', $__astroCompiler_M, $t7)[1];
$l15 = (($l13 === $l14)) ? ((int)(($l11 < $l12))) : ((int)(($l13 < $l14)));
$t8 = $l9 + 16; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l16 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l9 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = (int)(($l11 < $l16));
$l11 = unpack('V', $__astroCompiler_M, $t9)[1];
$t11 = ($l15 !== ((($l13 === $l11)) ? $t10 : ((int)(($l13 < $l11)))));
if ($t11) { break 3; }
$l8 = ($l15 ^ ((($l14 === $l11)) ? ((int)(($l12 < $l16))) : ((int)(($l14 < $l11))))) ? $l9 : $l10;
break 3;
} while (false);
C578::f578($l0, $l1, $l2, $l3, $l7);
} while (false);
$__astroCompiler_G0 = ($l7 + 48) & 0xFFFFFFFF;
return;
} while (false);
$t12 = $l8 + 24; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l7 + 24; $t14 = unpack('V', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l8 + 16; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$t16 = $l7 + 16; $t17 = unpack('P', $__astroCompiler_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$t18 = $l8 + 8; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
$t19 = $l7 + 8; $t20 = unpack('P', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
__st64($__astroCompiler_M, $t19, $t20);
$t21 = $l8; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$t22 = $l7; $t23 = unpack('P', $__astroCompiler_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
$l9 = __divu((($l8 - $l0) & 0xFFFFFFFF), 28);
do {
do {
$t24 = ($l5 === 0);
if ($t24) { break 1; }
$t25 = $l5 + 16; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l8 + 16; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = $l5 + 12; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l10 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l8 + 12; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l8 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = (((($l10 === $l8)) ? ((int)(((unpack('V', $__astroCompiler_M, $t25)[1]) < (unpack('V', $__astroCompiler_M, $t26)[1])))) : ((int)(($l10 < $l8)))) !== 1);
if ($t29) { break 2; }
} while (false);
$t30 = C592::f592($l0, $l1, $l2, $l3, $l9, 0, $l7);
$l8 = $t30;
$t31 = ($l8 === 0);
if ($t31) { break 1; }
C582::f582(($l7 + 32) & 0xFFFFFFFF, $l0, $l1, $l8, 1081544);
$t32 = $l7 + 36; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l1 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l7 + 32; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l0 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l7 + 40; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = $l7 + 44; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
C583::f583(unpack('V', $__astroCompiler_M, $t34)[1], unpack('V', $__astroCompiler_M, $t35)[1], $l2, $l3, $l4, $l7, $l6);
continue 2;
} while (false);
do {
$t36 = C591::f591($l0, $l1, $l2, $l3, $l9, 1, $l7);
$l8 = $t36;
$t37 = ($l1 < $l8);
if ($t37) { break 1; }
$l1 = ($l1 - $l8) & 0xFFFFFFFF;
$l0 = ($l0 + (__mul32($l8, 28))) & 0xFFFFFFFF;
$l5 = 0;
continue 2;
} while (false);
break;
}
C11770::f11770($l8, $l1, $l1, 1081560);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
