<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5512 {
public static function f5512($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
$t0 = $l0 + 16; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 20; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = C716::f716($l3, $l4, 1153436, 6);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = C716::f716($l3, $l4, 1153442, 3);
$t5 = ($t4 === 0);
if ($t5) { break 3; }
$t6 = C5842::f5842(($l0 + 40) & 0xFFFFFFFF, 1153452);
$t7 = ($t6 === 0);
if ($t7) { break 3; }
$t8 = $l1 + 116; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = C7112::f7112(unpack('V', $__astroCompiler_M, $t8)[1]);
$t10 = $t9;
if ($t10) { break 3; }
$t11 = $l1 + 104; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l3 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l1 + 220; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l4 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l1 + 224; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l5 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l2 + 28; $t15 = ($l1 + 204) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l2 + 24; $t17 = $l5; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l2 + 20; $t19 = $l4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l2 + 16; $t21 = $l3; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C5839::f5839(($l2 + 8) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF);
do {
$t22 = $l2 + 8; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$l3 = ord($__astroCompiler_M[$t22]);
$t23 = ($l3 + 4294967218) & 0xFFFFFFFF;
if ($t23 === 0) { break 5; } elseif ($t23 === 1) { continue 2; } elseif ($t23 === 2) { continue 2; } elseif ($t23 === 3) { break 5; } else { break 1; }
} while (false);
do {
$t24 = ($l3 === 255);
if ($t24) { break 1; }
$t25 = ($l3 !== 68);
if ($t25) { continue 2; }
} while (false);
break;
}
$t26 = $l1 + 108; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = $l2 + 20; $t28 = unpack('V', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$l5 = ($l1 + 120) & 0xFFFFFFFF;
$t29 = $l2 + 16; $t30 = $l5; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t31 = C5793::f5793(($l2 + 16) & 0xFFFFFFFF);
$l3 = $t31;
$t32 = ($l3 === 0);
if ($t32) { break 3; }
$t33 = C5772::f5772($l5, $l3);
$l3 = $t33;
$l4 = $l3 & 20;
$t34 = $l3 & 8;
if ($t34) { continue 1; }
$t35 = ($l4 === 0);
if ($t35) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t36 = C5842::f5842(($l0 + 40) & 0xFFFFFFFF, 1153464);
$t37 = ($t36 === 0);
if ($t37) { break 2; }
$t38 = $l1 + 116; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = C7115::f7115(unpack('V', $__astroCompiler_M, $t38)[1]);
$t40 = $t39;
if ($t40) { break 2; }
$t41 = $l0 + 4; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l3 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = $l0; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l0 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = C5313::f5313(1149723, 33);
$t44 = C6882::f6882($t43, 1149756, 42);
$t45 = C6877::f6877($t44, $l0, $l3);
C5648::f5648($l1, $t45);
break 2;
} while (false);
$t46 = $l0 + 4; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l3 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = $l0; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l0 = unpack('V', $__astroCompiler_M, $t47)[1];
$t48 = C5313::f5313(1149608, 32);
$t49 = C6882::f6882($t48, 1149640, 83);
$t50 = C6877::f6877($t49, $l0, $l3);
C5648::f5648($l1, $t50);
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
