<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3073 {
public static function f3073($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l4 = $l1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t0 = $l4; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l5 = ord($__astroCompiler_M[$t0]);
$t1 = ($l5 === 49);
if ($t1) { break 1; }
do {
do {
$t2 = ($l5 !== 15);
if ($t2) { break 1; }
$t3 = $l4 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
$l4 = ($l5 + 8) & 0xFFFFFFFF;
$t4 = $l5 + 8; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ((ord($__astroCompiler_M[$t4])) !== 49);
if ($t5) { continue 4; }
$t6 = $l5 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l6 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = C1162::f1162(($l6 + 24) & 0xFFFFFFFF, 1101736);
$t8 = ($t7 === 0);
if ($t8) { continue 4; }
$l7 = 1;
$t9 = C3074::f3074($l0, ($l6 + 8) & 0xFFFFFFFF, $l2);
$t10 = ($t9 === 0);
if ($t10) { break 2; }
$t11 = $l5 + 24; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = ((unpack('V', $__astroCompiler_M, $t11)[1]) === 0);
if ($t12) { break 2; }
$t13 = $l5 + 20; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l8 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l8; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = ((ord($__astroCompiler_M[$t14])) !== 23);
if ($t15) { break 2; }
$t16 = $l8 + 4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
C5931::f5931(($l3 + 32) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t16)[1]) + 8) & 0xFFFFFFFF);
$t17 = $l3 + 36; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l5 = ((unpack('V', $__astroCompiler_M, $t17)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t18 = $l3 + 32; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l4 = unpack('V', $__astroCompiler_M, $t18)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t19 = ($l5 === 0);
if ($t19) { break 2; }
do {
$t20 = $l4; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = ord($__astroCompiler_M[$t20]);
if ($t21) { break 1; }
$t22 = (($l4 + 4) & 0xFFFFFFFF); if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l6 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l6 + 8; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$t24 = ((ord($__astroCompiler_M[$t23])) !== 64);
if ($t24) { break 1; }
$t25 = $l6 + 12; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l6 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l6 + 8; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l1 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l6 + 12; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l6 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = C716::f716($l1, $l6, 1096000, 11);
$t29 = $t28;
if ($t29) { break 5; }
$t30 = C716::f716($l1, $l6, 1096724, 11);
$t31 = $t30;
if ($t31) { break 5; }
} while (false);
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t32 = $l8 + 4; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
C3068::f3068($l0, ((unpack('V', $__astroCompiler_M, $t32)[1]) + 8) & 0xFFFFFFFF, $l2);
break 2;
} while (false);
$l7 = 0;
$t33 = C3074::f3074($l0, $l1, $l2);
$t34 = ($t33 === 0);
if ($t34) { break 1; }
$t35 = $l2 + 352; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l4 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = $l0 + 38; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$t37 = $l0 + 36; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
C1147::f1147(($l3 + 40) & 0xFFFFFFFF, $l4, (((ord($__astroCompiler_M[$t36])) + (ord($__astroCompiler_M[$t37]))) & 0xFFFFFFFF) & 3);
C3068::f3068($l0, ($l3 + 40) & 0xFFFFFFFF, $l2);
$t38 = C2775::f2775($l4, 0, 0, ($l3 + 40) & 0xFFFFFFFF);
C1154::f1154(($l3 + 56) & 0xFFFFFFFF, $l4, 23, $t38);
C2616::f2616(($l3 + 24) & 0xFFFFFFFF, $l1, $l4);
$t39 = $l3 + 28; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l5 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l3 + 24; if ($t40 < 0 || $t40 + 1 > $__astroCompiler_N) __oob($t40);
$l6 = ord($__astroCompiler_M[$t40]);
$t41 = C1098::f1098(1101724, 10);
$l0 = $t41;
$t42 = $l3 + 92; $t43 = 4294967295; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l3 + 88; $t45 = $l0; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l3 + 84; $t47 = 10; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l3 + 80; $t49 = 1101724; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l3 + 72; $t51 = 0; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
C2472::f2472(($l3 + 16) & 0xFFFFFFFF, $l4, 0, 0, $l6, $l5, ($l3 + 72) & 0xFFFFFFFF, 0);
$t52 = $l3 + 20; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
C1096::f1096(($l3 + 8) & 0xFFFFFFFF, $l4, 0, 0, 49, unpack('V', $__astroCompiler_M, $t52)[1], ($l3 + 56) & 0xFFFFFFFF);
$t53 = $l3 + 12; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = $l1 + 4; $t55 = unpack('V', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l1; $t57 = 15; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255);
$l7 = 1;
} while (false);
$__astroCompiler_G0 = ($l3 + 96) & 0xFFFFFFFF;
$s0 = $l7;
return $s0;
} while (false);
$t58 = $l4 + 4; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l4 = ((unpack('V', $__astroCompiler_M, $t58)[1]) + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
