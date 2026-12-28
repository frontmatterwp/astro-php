<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11483 {
public static function f11483($l0, $l1) {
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
$l8 = 0;
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 20; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 24; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l1 + 16; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$l6 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
$l7 = ($l3 + $l6) & 0xFFFFFFFF;
$t3 = ($l7 >= $l5);
if ($t3) { break 1; }
$l8 = 1;
do {
$t4 = C11454::f11454($l1);
$t5 = ($t4 & 255) + 1224024; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ord($__astroCompiler_M[$t5]);
if ($t6 === 0) { break 6; } elseif ($t6 === 1) { break 1; } elseif ($t6 === 2) { break 5; } elseif ($t6 === 3) { break 6; } elseif ($t6 === 4) { break 4; } elseif ($t6 === 5) { break 2; } else { break 6; }
} while (false);
$t7 = $l1 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C11484::f11484(($l2 + 20) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t7)[1]) + $l3) & 0xFFFFFFFF, $l6);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t8 = $l1 + 24; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l3 = unpack('V', $__astroCompiler_M, $t8)[1];
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t9 = ($l7 >= $l5);
if ($t9) { break 2; }
do {
do {
do {
do {
do {
do {
do {
$t10 = C11454::f11454($l1);
$l6 = $t10;
$t11 = ($l6 & 255) + 1224280; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ord($__astroCompiler_M[$t11]);
if ($t12 === 0) { break 1; } elseif ($t12 === 1) { break 7; } elseif ($t12 === 2) { break 2; } elseif ($t12 === 3) { break 3; } elseif ($t12 === 4) { break 4; } elseif ($t12 === 5) { break 5; } elseif ($t12 === 6) { break 9; } else { break 1; }
} while (false);
$t13 = $l1 + 20; $t14 = ($l7 + 1) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
C3077::f3077(($l2 + 20) & 0xFFFFFFFF, $l6);
break 5;
} while (false);
$t15 = $l1 + 20; $t16 = ($l7 + 1) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
C11430::f11430(($l2 + 20) & 0xFFFFFFFF, 1232106, 3);
break 4;
} while (false);
$t17 = $l1 + 20; $t18 = ($l7 + 1) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t19 = $l1 + 24; $t20 = $l3; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
C3077::f3077(($l2 + 20) & 0xFFFFFFFF, $l6);
break 3;
} while (false);
$t21 = $l1 + 20; $t22 = ($l7 + 1) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
C3077::f3077(($l2 + 20) & 0xFFFFFFFF, $l6);
break 2;
} while (false);
$t23 = $l1 + 20; $t24 = ($l7 + 1) & 0xFFFFFFFF; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t25 = $l1 + 24; $t26 = $l3; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
C3077::f3077(($l2 + 20) & 0xFFFFFFFF, $l6);
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t27 = C11451::f11451($l1, 1);
$t28 = ($t27 === 0);
if ($t28) { break 2; }
} while (false);
$t29 = $l2 + 28; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l2 + 40; $t31 = unpack('V', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l2 + 20; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = $l2 + 32; $t34 = unpack('P', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
C11485::f11485($l2, ($l2 + 32) & 0xFFFFFFFF);
$t35 = $l2; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l6 = unpack('V', $__astroCompiler_M, $t35)[1];
$l1 = 4294967295;
break 4;
} while (false);
$t36 = $l1 + 20; $t37 = ($l7 + 1) & 0xFFFFFFFF; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
C11486::f11486($l1, ($l2 + 20) & 0xFFFFFFFF);
$t38 = $l1 + 16; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l5 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l1 + 20; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l7 = unpack('V', $__astroCompiler_M, $t39)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t40 = $l1 + 12; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
C11439::f11439(($l2 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t40)[1]) + $l3) & 0xFFFFFFFF, $l6);
$t41 = $l2 + 12; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l1 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = $l2 + 8; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l6 = unpack('V', $__astroCompiler_M, $t42)[1];
} while (false);
$t43 = $l0 + 4; $t44 = $l1; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l0; $t46 = $l6; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
return;
} while (false);
$l8 = 4294967295;
} while (false);
$l4 = ($l4 + $l8) & 0xFFFFFFFF;
$t47 = $l1 + 24; $t48 = $l4; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
} while (false);
$t49 = $l1 + 20; $t50 = ((($l3 + $l6) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
