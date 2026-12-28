<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C37 {
public static function f37($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 6; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 3; } elseif ($t1 === 4) { break 4; } elseif ($t1 === 5) { break 5; } else { break 6; }
} while (false);
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l0 + 1; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l0 = ord($__astroCompiler_M[$t3]);
C11382::f11382(unpack('V', $__astroCompiler_M, $t2)[1], ($l0) ? 1079003 : 1078998, ($l0) ? 4 : 5);
$t4 = $l2 + 28; $t5 = 255; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$t6 = C8::f8(($l2 + 28) & 0xFFFFFFFF);
$l3 = $t6;
break 7;
} while (false);
$t7 = C38::f38(($l0 + 8) & 0xFFFFFFFF, $l1);
$l3 = $t7;
break 6;
} while (false);
$t8 = $l0 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = C39::f39($l1, unpack('V', $__astroCompiler_M, $t8)[1], unpack('V', $__astroCompiler_M, $t9)[1]);
$l3 = $t10;
break 5;
} while (false);
$t11 = C40::f40($l1, ($l0 + 4) & 0xFFFFFFFF);
$l3 = $t11;
break 4;
} while (false);
$t12 = $l0 + 12; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l4 = unpack('V', $__astroCompiler_M, $t12)[1];
$l5 = 1;
$t13 = $l1; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
C11382::f11382(unpack('V', $__astroCompiler_M, $t13)[1], 1079012, 1);
$t14 = $l2 + 28; $t15 = 255; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255);
$t16 = C8::f8(($l2 + 28) & 0xFFFFFFFF);
$l3 = $t16;
$t17 = $l3;
if ($t17) { break 3; }
do {
$t18 = $l4;
if ($t18) { break 1; }
C41::f41(($l2 + 28) & 0xFFFFFFFF, $l1);
$t19 = C8::f8(($l2 + 28) & 0xFFFFFFFF);
$l3 = $t19;
$t20 = $l3;
if ($t20) { break 4; }
$l5 = 0;
} while (false);
$t21 = $l2 + 24; $t22 = $l5; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255);
$t23 = $l2 + 20; $t24 = $l1; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0 + 8; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l3 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l0 + 4; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l0 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l2 + 60; $t28 = ($l0) ? $l4 : 0; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l2 + 56; $t30 = $l3; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l2 + 52; $t32 = $l0; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l2 + 48; $t34 = 0; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$l1 = (int)(($l0 !== 0));
$t35 = $l2 + 44; $t36 = $l1; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l2 + 40; $t38 = $l3; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l2 + 36; $t40 = $l0; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l2 + 32; $t42 = 0; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l2 + 28; $t44 = $l1; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C5158::f5158(($l2 + 8) & 0xFFFFFFFF, ($l2 + 28) & 0xFFFFFFFF);
$t45 = $l2 + 8; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l0 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = ($l0 === 0);
if ($t46) { break 3; }
$t47 = $l2 + 12; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = C42::f42(($l2 + 20) & 0xFFFFFFFF, $l0, unpack('V', $__astroCompiler_M, $t47)[1]);
$l3 = $t48;
$t49 = ($l3 === 0);
if ($t49) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C43::f43(($l2 + 28) & 0xFFFFFFFF, $l1);
$t50 = C8::f8(($l2 + 28) & 0xFFFFFFFF);
$l3 = $t50;
break 2;
} while (false);
do {
$t51 = $l2 + 24; if ($t51 < 0 || $t51 + 1 > $__astroCompiler_N) __oob($t51);
$t52 = ord($__astroCompiler_M[$t51]);
if ($t52) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t53 = $l2 + 20; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
C41::f41(($l2 + 28) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t53)[1]);
$t54 = C8::f8(($l2 + 28) & 0xFFFFFFFF);
$l3 = $t54;
} while (false);
$__astroCompiler_G0 = ($l2 + 64) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
