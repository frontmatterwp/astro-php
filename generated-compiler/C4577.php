<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4577 {
public static function f4577($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l3 + 8; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l3 + 12; $t6 = unpack('V', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t7 = $l1 + 288; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$l7 = unpack('P', $__astroCompiler_M, $t7)[1];
do {
do {
do {
do {
$t8 = $l1 + 312; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = unpack('V', $__astroCompiler_M, $t8)[1];
if ($t9) { break 1; }
do {
do {
do {
do {
do {
$t10 = $l1 + 296; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$l4 = (((unpack('P', $__astroCompiler_M, $t10)[1]) & 0xFFFFFFFF)) & 255;
$t11 = ($l4 + 4294967189) & 0xFFFFFFFF;
if ($t11 === 0) { break 4; } elseif ($t11 === 1) { break 2; } elseif ($t11 === 2) { break 5; } else { break 1; }
} while (false);
$t12 = ($l4 === 167);
if ($t12) { break 2; }
} while (false);
$t13 = $l3 + 8; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l0 + 8; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l3; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$t17 = $l0; $t18 = unpack('P', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
C3517::f3517(($l0 + 16) & 0xFFFFFFFF, $l1);
break 5;
} while (false);
$t19 = C3969::f3969($l1);
C3555::f3555($l3, 0, $t19);
continue 7;
} while (false);
C3604::f3604($l1);
$l4 = ($l7 & 0xFFFFFFFF);
$t20 = $l1 + 296; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$l5 = ord($__astroCompiler_M[$t20]);
$t21 = ($l5 === 130);
if ($t21) { break 4; }
$t22 = (((($l5 + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t22) { break 5; }
$l6 = ($l0 + 16) & 0xFFFFFFFF;
do {
$t23 = ($l5 === 141);
if ($t23) { break 1; }
$t24 = $l3 + 8; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$t25 = $l0 + 8; $t26 = unpack('P', $__astroCompiler_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
$t27 = $l3; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$t28 = $l0; $t29 = unpack('P', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
C3517::f3517($l6, $l1);
break 4;
} while (false);
C3604::f3604($l1);
C4594::f4594($l6, $l1, $l4, $l2);
$t30 = $l3 + 8; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$t31 = $l0 + 8; $t32 = unpack('P', $__astroCompiler_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
__st64($__astroCompiler_M, $t31, $t32);
$t33 = $l3; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
$t34 = $l0; $t35 = unpack('P', $__astroCompiler_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
__st64($__astroCompiler_M, $t34, $t35);
break 3;
} while (false);
C3604::f3604($l1);
$l4 = ($l7 & 0xFFFFFFFF);
do {
$t36 = C3601::f3601($l1, 102);
$t37 = $t36;
if ($t37) { break 1; }
$t38 = C4595::f4595($l1, $l4, 1);
C3555::f3555($l3, 3, $t38);
continue 6;
} while (false);
$t39 = C3973::f3973($l1, $l4);
C3555::f3555($l3, 4, $t39);
continue 5;
} while (false);
$t40 = $l3 + 8; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$t41 = $l0 + 8; $t42 = unpack('P', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
$t43 = $l3; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$t44 = $l0; $t45 = unpack('P', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
$t46 = $l0 + 28; $t47 = 4294967295; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l0 + 20; $t49 = $l7; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
__st64($__astroCompiler_M, $t48, $t49);
$t50 = $l0 + 16; $t51 = 1; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return;
} while (false);
$t52 = C4580::f4580($l1, $l4, 1);
C3555::f3555($l3, 2, $t52);
continue 2;
} while (false);
$t53 = C4575::f4575($l1, $l4, 1);
C3555::f3555($l3, 1, $t53);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
