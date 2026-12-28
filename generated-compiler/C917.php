<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C917 {
public static function f917($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = ($l3 + 4294967286) & 0xFFFFFFFF;
if ($t1 === 0) { break 9; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 2; } elseif ($t1 === 4) { break 2; } elseif ($t1 === 5) { break 3; } elseif ($t1 === 6) { break 3; } elseif ($t1 === 7) { break 2; } elseif ($t1 === 8) { break 4; } elseif ($t1 === 9) { break 2; } elseif ($t1 === 10) { break 2; } elseif ($t1 === 11) { break 5; } elseif ($t1 === 12) { break 2; } elseif ($t1 === 13) { break 2; } elseif ($t1 === 14) { break 6; } else { break 1; }
} while (false);
$t2 = ($l3 === 32);
if ($t2) { break 7; }
} while (false);
C772::f772($l0, $l1);
break 11;
} while (false);
C865::f865($l0, $l1);
break 10;
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C864::f864($l0, unpack('V', $__astroCompiler_M, $t3)[1]);
break 9;
} while (false);
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C918::f918($l0, unpack('V', $__astroCompiler_M, $t4)[1]);
break 8;
} while (false);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l1 = ((unpack('V', $__astroCompiler_M, $t5)[1]) + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l1 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C773::f773($l0, unpack('V', $__astroCompiler_M, $t7)[1], unpack('V', $__astroCompiler_M, $t8)[1]);
$t9 = $l1 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C5931::f5931(($l2 + 16) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t9)[1]) + 20) & 0xFFFFFFFF);
$t10 = $l2 + 16; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l2 + 20; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
C871::f871(($l2 + 28) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t10)[1], unpack('V', $__astroCompiler_M, $t11)[1]);
$t12 = $l2 + 28; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = ((unpack('V', $__astroCompiler_M, $t12)[1]) + 2) & 0xFFFFFFFF;
if ($t13 === 0) { break 2; } elseif ($t13 === 1) { break 4; } else { break 3; }
} while (false);
$t14 = $l1 + 4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
C916::f916($l0, unpack('V', $__astroCompiler_M, $t14)[1]);
break 4;
} while (false);
$l3 = ($l0 + 144) & 0xFFFFFFFF;
C11382::f11382($l3, 1086084, 12);
$t15 = C920::f920($l1);
C861::f861($l0, $t15);
C787::f787($l0, $l1);
C11382::f11382($l3, 1086096, 2);
break 3;
} while (false);
$t16 = $l2 + 36; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l2 + 72; $t18 = unpack('V', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l2 + 28; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$t20 = $l2 + 64; $t21 = unpack('P', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$t22 = $l2 + 40; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = $l2 + 44; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
C773::f773($l0, unpack('V', $__astroCompiler_M, $t22)[1], unpack('V', $__astroCompiler_M, $t23)[1]);
$l3 = ($l0 + 144) & 0xFFFFFFFF;
C11382::f11382($l3, 1086100, 2);
$t24 = $l2 + 68; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = $l2 + 72; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
C11382::f11382($l3, unpack('V', $__astroCompiler_M, $t24)[1], unpack('V', $__astroCompiler_M, $t25)[1]);
C11382::f11382($l3, 1085686, 3);
$t26 = C920::f920($l1);
C861::f861($l0, $t26);
$t27 = $l0 + 447; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$l4 = ord($__astroCompiler_M[$t27]);
$t28 = $l0 + 447; $t29 = 1; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255);
C787::f787($l0, $l1);
$t30 = $l0 + 447; $t31 = $l4; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255);
C11382::f11382($l3, 1086096, 2);
C20::f20(($l2 + 64) & 0xFFFFFFFF);
break 2;
} while (false);
$t32 = $l2 + 40; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l2 + 56; $t34 = unpack('V', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l2 + 32; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$t36 = $l2 + 48; $t37 = unpack('P', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
$l3 = ($l0 + 144) & 0xFFFFFFFF;
C11382::f11382($l3, 1086098, 2);
$t38 = $l2 + 52; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = $l2 + 56; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
C808::f808(($l2 + 64) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t38)[1], unpack('V', $__astroCompiler_M, $t39)[1]);
C3367::f3367(($l2 + 8) & 0xFFFFFFFF, ($l2 + 64) & 0xFFFFFFFF);
$t40 = $l2 + 8; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = $l2 + 12; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
C11382::f11382($l3, unpack('V', $__astroCompiler_M, $t40)[1], unpack('V', $__astroCompiler_M, $t41)[1]);
C140::f140(($l2 + 64) & 0xFFFFFFFF);
C11382::f11382($l3, 1085690, 3);
$t42 = C920::f920($l1);
C861::f861($l0, $t42);
$t43 = $l0 + 447; if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$l4 = ord($__astroCompiler_M[$t43]);
$t44 = $l0 + 447; $t45 = 1; if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255);
C787::f787($l0, $l1);
$t46 = $l0 + 447; $t47 = $l4; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255);
C11382::f11382($l3, 1086096, 2);
C20::f20(($l2 + 48) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l2 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
