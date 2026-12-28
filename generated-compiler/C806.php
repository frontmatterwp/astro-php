<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C806 {
public static function f806($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l2 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = ($l2 === 0);
if ($t0) { break 2; }
do {
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ord($__astroCompiler_M[$t1]);
if ($t2) { break 1; }
$t3 = (($l1 + 4) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
$l5 = ($l4 + 8) & 0xFFFFFFFF;
$t4 = C757::f757($l5, 1086421, 8);
$l6 = $t4;
$t5 = C757::f757($l5, 1086429, 8);
$l5 = $t5;
$t6 = $l6;
if ($t6) { break 4; }
$t7 = $l5;
if ($t7) { break 4; }
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = $l0; $t9 = 4294967295; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
break 2;
} while (false);
$l1 = ($l6) ? 1083260 : 1087236;
do {
do {
do {
do {
$t10 = $l4 + 16; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ord($__astroCompiler_M[$t10]);
if ($t11 === 0) { break 2; } elseif ($t11 === 1) { break 3; } else { break 1; }
} while (false);
C636::f636(($l3 + 32) & 0xFFFFFFFF, 1087240, 6);
$l6 = 0;
$l2 = 0;
break 3;
} while (false);
do {
$t12 = $l5;
if ($t12) { break 1; }
$t13 = $l4 + 20; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l2 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l2 + 8; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l2 + 12; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
C808::f808(($l3 + 20) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t14)[1], unpack('V', $__astroCompiler_M, $t15)[1]);
$t16 = $l3 + 12; $t17 = 9; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l3 + 8; $t19 = ($l3 + 20) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
C635::f635(($l3 + 32) & 0xFFFFFFFF, 1078624, ($l3 + 8) & 0xFFFFFFFF);
C140::f140(($l3 + 20) & 0xFFFFFFFF);
$l2 = 0;
$l6 = 1;
break 3;
} while (false);
$t20 = $l4 + 20; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l2 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l2 + 8; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = $l2 + 12; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
C636::f636(($l3 + 32) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t21)[1], unpack('V', $__astroCompiler_M, $t22)[1]);
$l2 = 1;
$l6 = 0;
break 2;
} while (false);
$l2 = 0;
$t23 = $l3 + 16; $t24 = 0; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l3 + 8; $t26 = 4294967296; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
do {
$t27 = $l4 + 20; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l5 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l5 + 8; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$t29 = ((ord($__astroCompiler_M[$t28])) === 64);
if ($t29) { break 1; }
C94::f94(($l3 + 20) & 0xFFFFFFFF, ($l5 + 8) & 0xFFFFFFFF);
C20::f20(($l3 + 8) & 0xFFFFFFFF);
$t30 = $l3 + 28; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = $l3 + 16; $t32 = unpack('V', $__astroCompiler_M, $t30)[1]; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l3 + 20; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
$t34 = $l3 + 8; $t35 = unpack('P', $__astroCompiler_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
__st64($__astroCompiler_M, $t34, $t35);
} while (false);
$t36 = $l3 + 16; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = $l3 + 40; $t38 = unpack('V', $__astroCompiler_M, $t36)[1]; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l3 + 8; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
$t40 = $l3 + 32; $t41 = unpack('P', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
__st64($__astroCompiler_M, $t40, $t41);
} while (false);
$t42 = $l3 + 32; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$t43 = $l0; $t44 = unpack('P', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
__st64($__astroCompiler_M, $t43, $t44);
$t45 = $l3 + 40; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = $l0 + 8; $t47 = unpack('V', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l0 + 21; $t49 = $l2; if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255);
$t50 = $l0 + 20; $t51 = $l6; if ($t50 < 0 || $t50 + 1 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255);
$t52 = $l0 + 16; $t53 = 4; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l0 + 12; $t55 = $l1; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l4; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
$t57 = $l0 + 24; $t58 = unpack('P', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
__st64($__astroCompiler_M, $t57, $t58);
} while (false);
$__astroCompiler_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
