<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C701 {
public static function f701($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = (($l4 > 20)) ? (($l4 + 4294967275) & 0xFFFFFFFF) : 12;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 5; } elseif ($t1 === 5) { break 6; } elseif ($t1 === 6) { break 7; } elseif ($t1 === 7) { break 8; } elseif ($t1 === 8) { break 9; } elseif ($t1 === 9) { break 10; } elseif ($t1 === 10) { break 11; } elseif ($t1 === 11) { break 12; } elseif ($t1 === 12) { break 13; } elseif ($t1 === 13) { break 14; } elseif ($t1 === 14) { break 15; } elseif ($t1 === 15) { break 16; } elseif ($t1 === 16) { break 18; } elseif ($t1 === 17) { break 17; } else { break 1; }
} while (false);
C10136::f10136($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
break 18;
} while (false);
C7489::f7489($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
break 17;
} while (false);
C9151::f9151($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
break 16;
} while (false);
C7413::f7413($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
break 15;
} while (false);
C10303::f10303($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
break 14;
} while (false);
C8686::f8686($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
break 13;
} while (false);
C8716::f8716($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
break 12;
} while (false);
C9018::f9018($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
break 11;
} while (false);
C10288::f10288($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
break 10;
} while (false);
C7488::f7488($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
break 9;
} while (false);
C9015::f9015($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
break 8;
} while (false);
C8920::f8920($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
break 7;
} while (false);
C7428::f7428($l0, $l1, $l2);
break 6;
} while (false);
C8789::f8789($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
break 5;
} while (false);
C10169::f10169($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
break 4;
} while (false);
C9149::f9149($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
break 3;
} while (false);
C8868::f8868($l0, ($l1 + 4) & 0xFFFFFFFF, $l2, 0);
break 2;
} while (false);
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = __mul32((unpack('V', $__astroCompiler_M, $t2)[1]), 68);
$t3 = $l1 + 16; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l5 = ord($__astroCompiler_M[$t3]);
$t4 = $l1 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l1 = unpack('V', $__astroCompiler_M, $t4)[1];
$l6 = 1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t5 = ($l4 === 0);
if ($t5) { break 2; }
do {
$t6 = $l6 & 1;
if ($t6) { break 1; }
do {
do {
do {
$t7 = $l5;
if ($t7 === 0) { break 1; } elseif ($t7 === 1) { break 2; } elseif ($t7 === 2) { break 3; } else { break 1; }
} while (false);
C11753::f11753(1080237, 40, 1082100);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7486::f7486($l3, $l2, 32);
$t8 = $l3; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l6 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = ($l6 === 4294967294);
if ($t9) { break 2; }
$t10 = $l3 + 28; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l0 + 28; $t12 = unpack('V', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l3 + 20; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l0 + 20; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l3 + 12; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$t17 = $l0 + 12; $t18 = unpack('P', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
$t19 = $l3 + 4; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$t20 = $l0 + 4; $t21 = unpack('P', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$t22 = $l0; $t23 = $l6; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
break 5;
} while (false);
C7476::f7476($l3, $l2, 44, 0);
$t24 = $l3; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l6 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = ($l6 === 4294967294);
if ($t25) { break 1; }
$t26 = $l3 + 28; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = $l0 + 28; $t28 = unpack('V', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l3 + 20; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$t30 = $l0 + 20; $t31 = unpack('P', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
$t32 = $l3 + 12; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = $l0 + 12; $t34 = unpack('P', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
$t35 = $l3 + 4; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$t36 = $l0 + 4; $t37 = unpack('P', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
$t38 = $l0; $t39 = $l6; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
break 4;
} while (false);
C701::f701($l3, $l1, $l2);
do {
$t40 = $l3; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l6 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = ($l6 === 4294967294);
if ($t41) { break 1; }
$t42 = $l3 + 28; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = $l0 + 28; $t44 = unpack('V', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l3 + 20; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$t46 = $l0 + 20; $t47 = unpack('P', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = $l3 + 12; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
$t49 = $l0 + 12; $t50 = unpack('P', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
__st64($__astroCompiler_M, $t49, $t50);
$t51 = $l3 + 4; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
$t52 = $l0 + 4; $t53 = unpack('P', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
__st64($__astroCompiler_M, $t52, $t53);
$t54 = $l0; $t55 = $l6; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
break 4;
} while (false);
$l1 = ($l1 + 68) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967228) & 0xFFFFFFFF;
$l6 = 0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t56 = $l0; $t57 = 4294967294; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
