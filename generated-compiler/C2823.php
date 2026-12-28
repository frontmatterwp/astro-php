<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2823 {
public static function f2823($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
do {
$t0 = $l2; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 16);
if ($t1) { break 1; }
$t2 = $l2 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l5 + 8; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l6 = ord($__astroCompiler_M[$t3]);
$t4 = ($l6 === 50);
if ($t4) { break 2; }
do {
do {
do {
do {
$t5 = $l6;
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } else { break 3; }
} while (false);
$t6 = $l5 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C2824::f2824(($l4 + 32) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t6)[1], $l3);
$t7 = $l4 + 36; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l5 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l4 + 32; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l1 = ord($__astroCompiler_M[$t8]);
break 3;
} while (false);
$t9 = $l5 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C2825::f2825(($l4 + 40) & 0xFFFFFFFF, $l1, ((unpack('V', $__astroCompiler_M, $t9)[1]) + 8) & 0xFFFFFFFF, $l3);
$t10 = $l4 + 44; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l5 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l4 + 40; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$l1 = ord($__astroCompiler_M[$t11]);
break 2;
} while (false);
$t12 = C1966::f1966(($l5 + 8) & 0xFFFFFFFF);
C2826::f2826(($l4 + 48) & 0xFFFFFFFF, $l1, $t12, $l3);
$t13 = $l4 + 52; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l5 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l4 + 48; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$l1 = ord($__astroCompiler_M[$t14]);
} while (false);
do {
$t15 = (($l1 & 255) === 255);
if ($t15) { break 1; }
C2827::f2827(($l4 + 24) & 0xFFFFFFFF, $l2, $l3);
$t16 = $l4 + 24; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$l2 = ord($__astroCompiler_M[$t16]);
$t17 = $l4 + 28; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l0 + 12; $t19 = unpack('V', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l0 + 8; $t21 = $l2; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255);
$t22 = $l0 + 4; $t23 = $l5; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l0; $t25 = $l1; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255);
break 4;
} while (false);
$t26 = $l0; $t27 = 255; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255);
break 3;
} while (false);
C11753::f11753(1094512, 40, 1098392);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C2827::f2827(($l4 + 16) & 0xFFFFFFFF, $l2, $l3);
$t28 = $l4 + 20; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = $l4 + 60; $t30 = unpack('V', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l4 + 16; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$t32 = $l4 + 56; $t33 = ord($__astroCompiler_M[$t31]); if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255);
C2828::f2828(($l4 + 8) & 0xFFFFFFFF, $l1, ($l4 + 56) & 0xFFFFFFFF, $l3);
$t34 = $l4 + 8; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$t35 = $l4 + 12; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
C2717::f2717($l4, ord($__astroCompiler_M[$t34]), unpack('V', $__astroCompiler_M, $t35)[1], 1098276, 98, 1098376);
$t36 = $l4; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$l2 = ord($__astroCompiler_M[$t36]);
$t37 = $l4 + 4; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l3 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l4 + 60; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = $l0 + 12; $t40 = unpack('V', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l4 + 56; if ($t41 < 0 || $t41 + 1 > $__astroCompiler_N) __oob($t41);
$t42 = $l0 + 8; $t43 = ord($__astroCompiler_M[$t41]); if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255);
$t44 = $l0 + 4; $t45 = $l3; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l0; $t47 = $l2; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255);
} while (false);
$__astroCompiler_G0 = ($l4 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
