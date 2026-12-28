<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9017 {
public static function f9017($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
$t0 = $l2 + 136; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l4 !== 4294967295);
if ($t1) { break 1; }
$l5 = 0;
break 2;
} while (false);
$t2 = $l2 + 172; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = (unpack('V', $__astroCompiler_M, $t2)[1]) + 29; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l5 = ord($__astroCompiler_M[$t3]);
} while (false);
$l6 = ($l2 + 136) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
do {
do {
$t4 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = unpack('V', $__astroCompiler_M, $t4)[1];
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } elseif ($t5 === 2) { break 3; } else { break 1; }
} while (false);
C8874::f8874($l0, $l2, 1204436, 4);
break 7;
} while (false);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$t6 = ($l4 === 4294967295);
if ($t6) { break 5; }
$t7 = ((($l5 ^ 1) & 1) === 0);
if ($t7) { break 2; }
break 5;
} while (false);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$t8 = ($l4 === 4294967295);
if ($t8) { break 3; }
$t9 = ((($l5 ^ 1) & 1) === 0);
if ($t9) { break 2; }
break 3;
} while (false);
C244::f244($l3, $l1);
$t10 = $l3; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l3 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l2 + 204; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
C10096::f10096($l6, unpack('V', $__astroCompiler_M, $t10)[1], unpack('V', $__astroCompiler_M, $t11)[1], unpack('V', $__astroCompiler_M, $t12)[1]);
break 3;
} while (false);
C244::f244(($l3 + 40) & 0xFFFFFFFF, $l1);
$t13 = $l3 + 40; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = $l3 + 44; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l2 + 204; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
C10096::f10096($l6, unpack('V', $__astroCompiler_M, $t13)[1], unpack('V', $__astroCompiler_M, $t14)[1], unpack('V', $__astroCompiler_M, $t15)[1]);
} while (false);
C244::f244(($l3 + 32) & 0xFFFFFFFF, $l1);
$t16 = $l3 + 32; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l3 + 36; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
C7513::f7513(($l3 + 24) & 0xFFFFFFFF, ($l3 + 52) & 0xFFFFFFFF, 12, unpack('V', $__astroCompiler_M, $t16)[1], unpack('V', $__astroCompiler_M, $t17)[1]);
do {
$t18 = $l3 + 24; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l4 = unpack('V', $__astroCompiler_M, $t18)[1];
$l6 = ($l4) ? $l4 : 1198568;
$t19 = $l3 + 28; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l4 = ($l4) ? (unpack('V', $__astroCompiler_M, $t19)[1]) : 1;
$t20 = C716::f716($l6, $l4, 1204436, 4);
$t21 = $t20;
if ($t21) { break 1; }
$t22 = C716::f716($l6, $l4, 1205697, 7);
$t23 = $t22;
if ($t23) { break 1; }
$t24 = C716::f716($l6, $l4, 1205704, 7);
$t25 = $t24;
if ($t25) { break 1; }
$t26 = C716::f716($l6, $l4, 1205711, 5);
$t27 = $t26;
if ($t27) { break 1; }
$t28 = C716::f716($l6, $l4, 1205716, 7);
$t29 = $t28;
if ($t29) { break 1; }
$t30 = C716::f716($l6, $l4, 1205723, 6);
$t31 = $t30;
if ($t31) { break 1; }
$t32 = C716::f716($l6, $l4, 1205729, 12);
$t33 = $t32;
if ($t33) { break 1; }
C244::f244(($l3 + 16) & 0xFFFFFFFF, $l1);
$t34 = $l3 + 16; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = $l3 + 20; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
C7459::f7459($l0, $l2, unpack('V', $__astroCompiler_M, $t34)[1], unpack('V', $__astroCompiler_M, $t35)[1], $l5 & 1);
break 3;
} while (false);
C244::f244(($l3 + 8) & 0xFFFFFFFF, $l1);
do {
$t36 = $l3 + 8; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = $l3 + 12; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = C8916::f8916(unpack('V', $__astroCompiler_M, $t36)[1], unpack('V', $__astroCompiler_M, $t37)[1], $l2);
$t39 = ($t38 === 0);
if ($t39) { break 1; }
$t40 = $l0 + 20; $t41 = 2147483648; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l0; $t43 = 4294967295; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
break 3;
} while (false);
$t44 = $l0; $t45 = 4294967294; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
break 2;
} while (false);
C7458::f7458($l0, $l1, $l2, $l5 & 1);
} while (false);
$__astroCompiler_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
