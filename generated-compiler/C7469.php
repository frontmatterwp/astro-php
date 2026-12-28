<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7469 {
public static function f7469($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l4 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$l6 = ($l5 + 4294967293) & 0xFFFFFFFF;
$t1 = (($l6 > $l5)) ? 0 : $l6;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 5; } elseif ($t1 === 2) { break 2; } else { break 5; }
} while (false);
$t2 = C7470::f7470($l1);
$l11 = $t2;
$t3 = ($l11 == (180.0));
if ($t3) { break 2; }
break 3;
} while (false);
$l11 = 0.0;
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ((ord($__astroCompiler_M[$t4])) === 0);
if ($t5) { break 2; }
} while (false);
C7471::f7471($l0, ($l1 + 8) & 0xFFFFFFFF, $l2);
break 3;
} while (false);
$t6 = ($l11 != (0.0));
if ($t6) { break 1; }
$t7 = $l2 + 228; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = (((ord($__astroCompiler_M[$t7])) & 1) === 0);
if ($t8) { break 1; }
$t9 = $l1 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l7 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l1 + 16; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l8 = __mul32((unpack('V', $__astroCompiler_M, $t10)[1]), 20);
$l9 = ($l7 + $l8) & 0xFFFFFFFF;
$l5 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t11 = ($l8 === $l5);
if ($t11) { break 2; }
do {
do {
do {
$l6 = ($l7 + $l5) & 0xFFFFFFFF;
$t12 = $l6; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l10 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = ($l10 + 2) & 0xFFFFFFFF;
if ($t13 === 0) { break 2; } elseif ($t13 === 1) { break 3; } else { break 1; }
} while (false);
$t14 = ($l10 !== 49);
if ($t14) { break 5; }
break 2;
} while (false);
$t15 = (($l6 + 4) & 0xFFFFFFFF); if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = ((unpack('V', $__astroCompiler_M, $t15)[1]) !== 49);
if ($t16) { break 4; }
} while (false);
$l5 = ($l5 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7472::f7472($l4, $l7, $l9);
C7471::f7471($l0, $l4, $l2);
C7473::f7473($l4);
break 2;
} while (false);
do {
$t17 = C7474::f7474($l1, 1198480);
$t18 = ($t17 === 0);
if ($t18) { break 1; }
$t19 = C7474::f7474($l1, 1198488);
$t20 = ($t19 === 0);
if ($t20) { break 1; }
C7475::f7475($l4, $l1, $l2, $l3);
do {
$t21 = $l4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l5 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = ($l5 === 4294967294);
if ($t22) { break 1; }
$t23 = $l4 + 28; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = $l0 + 28; $t25 = unpack('V', $__astroCompiler_M, $t23)[1]; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l4 + 20; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$t27 = $l0 + 20; $t28 = unpack('P', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
__st64($__astroCompiler_M, $t27, $t28);
$t29 = $l4 + 12; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$t30 = $l0 + 12; $t31 = unpack('P', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
$t32 = $l4 + 4; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = $l0 + 4; $t34 = unpack('P', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
$t35 = $l0; $t36 = $l5; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
break 3;
} while (false);
C7476::f7476($l4, $l2, 44, 0);
$t37 = $l4; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l5 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = ($l5 === 4294967294);
if ($t38) { break 1; }
$t39 = $l4 + 28; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = $l0 + 28; $t41 = unpack('V', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l4 + 20; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$t43 = $l0 + 20; $t44 = unpack('P', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
__st64($__astroCompiler_M, $t43, $t44);
$t45 = $l4 + 12; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$t46 = $l0 + 12; $t47 = unpack('P', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = $l4 + 4; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
$t49 = $l0 + 4; $t50 = unpack('P', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
__st64($__astroCompiler_M, $t49, $t50);
$t51 = $l0; $t52 = $l5; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
break 2;
} while (false);
C7471::f7471($l0, ($l1 + 8) & 0xFFFFFFFF, $l2);
} while (false);
$__astroCompiler_G0 = ($l4 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
