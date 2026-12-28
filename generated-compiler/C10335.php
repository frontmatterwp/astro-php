<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10335 {
public static function f10335($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C244::f244(($l3 + 48) & 0xFFFFFFFF, $l1);
do {
do {
do {
do {
do {
do {
do {
$t0 = $l3 + 52; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l4 === 0);
if ($t1) { break 1; }
$t2 = $l3 + 48; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C10338::f10338(($l3 + 72) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t2)[1], $l4);
$t3 = $l3 + 72; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
C7435::f7435(($l3 + 72) & 0xFFFFFFFF);
$t4 = ($l4 === 4294967294);
if ($t4) { break 1; }
C244::f244(($l3 + 40) & 0xFFFFFFFF, $l1);
$t5 = $l3 + 40; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l3 + 44; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = C7398::f7398(unpack('V', $__astroCompiler_M, $t5)[1], unpack('V', $__astroCompiler_M, $t6)[1], 1209761, 2);
$t8 = $t7;
if ($t8) { break 4; }
$t9 = $l3 + 68; $t10 = 0; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l3 + 60; $t12 = 4294967296; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
C244::f244(($l3 + 32) & 0xFFFFFFFF, $l1);
$t13 = $l3 + 32; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = $l3 + 36; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
C7397::f7397(($l3 + 72) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t13)[1], unpack('V', $__astroCompiler_M, $t14)[1], 32);
$l4 = 1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C10016::f10016(($l3 + 24) & 0xFFFFFFFF, ($l3 + 72) & 0xFFFFFFFF);
$t15 = $l3 + 24; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l5 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = ($l5 === 0);
if ($t16) { break 2; }
$t17 = $l3 + 28; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l6 = unpack('V', $__astroCompiler_M, $t17)[1];
do {
$t18 = $l4 & 1;
if ($t18) { break 1; }
C10095::f10095(($l3 + 60) & 0xFFFFFFFF, 32);
} while (false);
$l4 = 0;
$t19 = C9694::f9694($l5, $l6, ($l3 + 60) & 0xFFFFFFFF);
$t20 = ($t19 === 0);
if ($t20) { continue 1; }
break;
}
$t21 = $l0 + 20; $t22 = 2147483648; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0; $t24 = 4294967295; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
break 4;
} while (false);
C244::f244(($l3 + 16) & 0xFFFFFFFF, $l1);
$t25 = $l3 + 68; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l4 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l3 + 20; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = ($l4 < (((unpack('V', $__astroCompiler_M, $t26)[1]) + 2) & 0xFFFFFFFF));
if ($t27) { break 2; }
C7461::f7461(($l3 + 60) & 0xFFFFFFFF);
} while (false);
C244::f244($l3, $l1);
$t28 = $l3; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = $l3 + 4; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = C8916::f8916(unpack('V', $__astroCompiler_M, $t28)[1], unpack('V', $__astroCompiler_M, $t29)[1], $l2);
$t31 = ($t30 === 0);
if ($t31) { break 4; }
$t32 = $l0 + 20; $t33 = 2147483648; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0; $t35 = 4294967295; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
break 6;
} while (false);
$t36 = $l3 + 64; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
C8874::f8874($l0, $l2, unpack('V', $__astroCompiler_M, $t36)[1], $l4);
} while (false);
C7461::f7461(($l3 + 60) & 0xFFFFFFFF);
break 4;
} while (false);
C244::f244(($l3 + 8) & 0xFFFFFFFF, $l1);
$t37 = $l3 + 8; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = $l3 + 12; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = C8916::f8916(unpack('V', $__astroCompiler_M, $t37)[1], unpack('V', $__astroCompiler_M, $t38)[1], $l2);
$t40 = $t39;
if ($t40) { break 2; }
$t41 = $l0; $t42 = 4294967294; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
break 3;
} while (false);
$t43 = $l0; $t44 = 4294967294; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
break 2;
} while (false);
$t45 = $l0 + 20; $t46 = 2147483648; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l0; $t48 = 4294967295; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
