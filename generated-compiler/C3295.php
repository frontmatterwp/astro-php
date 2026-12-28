<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3295 {
public static function f3295($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l4 = ($l1 + 68) & 0xFFFFFFFF;
C5931::f5931($l3, $l4);
$t0 = $l3 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = ((unpack('V', $__astroCompiler_M, $t0)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t1 = $l3; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l6 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l5 === 0);
if ($t2) { break 2; }
do {
do {
do {
$t3 = $l6; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l7 = ord($__astroCompiler_M[$t3]);
$t4 = ($l7 === 67);
if ($t4) { break 1; }
$t5 = ((($l7 + 4294967258) & 0xFFFFFFFF) >= 2);
if ($t5) { break 2; }
break 3;
} while (false);
$t6 = (($l6 + 4) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = (unpack('V', $__astroCompiler_M, $t6)[1]) + 8; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = ((ord($__astroCompiler_M[$t7])) === 38);
if ($t8) { break 2; }
} while (false);
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t9 = $l1 + 76; $t10 = 0; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l1 + 68; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l6 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l1 + 72; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l5 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l1 + 68; $t14 = 4; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l2 + 352; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l7 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l1 + 80; $t17 = $l7; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l3 + 24; $t19 = 0; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l3 + 16; $t21 = 4; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$t22 = $l3 + 28; $t23 = $l7; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$l5 = ($l5 << (3 & 31)) & 0xFFFFFFFF;
$l8 = ($l6 + $l5) & 0xFFFFFFFF;
$t24 = $l3 + 12; $t25 = $l8; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l0; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$l0 = (ord($__astroCompiler_M[$t26])) & 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
do {
$t27 = ($l5 === 0);
if ($t27) { break 1; }
$t28 = $l6 + 4; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l7 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l6; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$l1 = ord($__astroCompiler_M[$t29]);
$t30 = ($l1 + 4294967258) & 0xFFFFFFFF;
if ($t30 === 0) { break 3; } elseif ($t30 === 1) { break 4; } else { break 2; }
} while (false);
$t31 = $l3 + 8; $t32 = $l8; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
C1330::f1330(($l3 + 8) & 0xFFFFFFFF);
$t33 = $l3 + 24; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
$t34 = $l4 + 8; $t35 = unpack('P', $__astroCompiler_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
__st64($__astroCompiler_M, $t34, $t35);
$t36 = $l3 + 16; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
$t37 = $l4; $t38 = unpack('P', $__astroCompiler_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
__st64($__astroCompiler_M, $t37, $t38);
break 7;
} while (false);
$t39 = ($l1 !== 67);
if ($t39) { break 3; }
$t40 = $l7 + 8; if ($t40 < 0 || $t40 + 1 > $__astroCompiler_N) __oob($t40);
$l9 = ord($__astroCompiler_M[$t40]);
$t41 = ($l9 === 31);
if ($t41) { break 3; }
$t42 = ($l9 !== 38);
if ($t42) { break 3; }
$t43 = $l7 + 12; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l9 = unpack('V', $__astroCompiler_M, $t43)[1];
$t44 = $l9 + 61; if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$t45 = ord($__astroCompiler_M[$t44]);
if ($t45) { break 3; }
do {
$t46 = $l0;
if ($t46) { break 1; }
$t47 = $l9; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = $l9 + 4; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = C3175::f3175(unpack('V', $__astroCompiler_M, $t47)[1], unpack('V', $__astroCompiler_M, $t48)[1]);
C2690::f2690($l2, $t49);
} while (false);
C2870::f2870($l9, 1, ($l3 + 16) & 0xFFFFFFFF, 0, $l2);
break 4;
} while (false);
do {
$t50 = $l0;
if ($t50) { break 1; }
$t51 = $l7; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$t52 = $l7 + 4; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$t53 = C3175::f3175(unpack('V', $__astroCompiler_M, $t51)[1], unpack('V', $__astroCompiler_M, $t52)[1]);
C2690::f2690($l2, $t53);
} while (false);
C2870::f2870($l7, 0, ($l3 + 16) & 0xFFFFFFFF, 0, $l2);
break 3;
} while (false);
$t54 = $l0;
if ($t54) { break 2; }
$t55 = $l7; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$t56 = $l7 + 4; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$t57 = C3175::f3175(unpack('V', $__astroCompiler_M, $t55)[1], unpack('V', $__astroCompiler_M, $t56)[1]);
C2690::f2690($l2, $t57);
break 2;
} while (false);
C2734::f2734(($l3 + 16) & 0xFFFFFFFF, $l1, $l7);
} while (false);
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
