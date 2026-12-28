<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4109 {
public static function f4109($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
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
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
$l5 = $l1 & 255;
$t0 = ($l5 + 4294967262) & 0xFFFFFFFF;
if ($t0 === 0) { break 6; } elseif ($t0 === 1) { break 7; } elseif ($t0 === 2) { break 8; } elseif ($t0 === 3) { break 9; } elseif ($t0 === 4) { break 10; } elseif ($t0 === 5) { break 2; } elseif ($t0 === 6) { break 2; } elseif ($t0 === 7) { break 2; } elseif ($t0 === 8) { break 2; } elseif ($t0 === 9) { break 2; } elseif ($t0 === 10) { break 2; } elseif ($t0 === 11) { break 2; } elseif ($t0 === 12) { break 2; } elseif ($t0 === 13) { break 2; } elseif ($t0 === 14) { break 11; } elseif ($t0 === 15) { break 11; } elseif ($t0 === 16) { break 11; } else { break 1; }
} while (false);
$t1 = ($l5 === 7);
if ($t1) { break 2; }
$t2 = ($l5 === 24);
if ($t2) { break 3; }
} while (false);
$t3 = $l4 + 76; $t4 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l4 + 72; $t6 = $l1; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255);
C6306::f6306(($l4 + 8) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF);
$t7 = $l4 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l4 + 12; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = C4167::f4167(unpack('V', $__astroCompiler_M, $t7)[1], unpack('V', $__astroCompiler_M, $t8)[1]);
C3548::f3548($l4, $l3, $t9);
$t10 = $l4 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l2 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l4; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$l1 = ord($__astroCompiler_M[$t11]);
break 14;
} while (false);
$l1 = 0;
break 13;
} while (false);
$t12 = $l2 + 8; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l1 = ord($__astroCompiler_M[$t12]);
$t13 = ($l1 === 10);
if ($t13) { break 8; }
$t14 = ($l1 === 23);
if ($t14) { break 8; }
$t15 = $l2 + 12; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l2 = unpack('V', $__astroCompiler_M, $t15)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t16 = C6182::f6182(($l2 + 8) & 0xFFFFFFFF);
$t17 = $t16; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l1 = ord($__astroCompiler_M[$t17]);
$t18 = ((($l1 + 4294967248) & 0xFFFFFFFF) < 3);
if ($t18) { break 7; }
$t19 = ($l1 === 7);
if ($t19) { break 7; }
$t20 = $l2; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l2 + 4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = C4167::f4167(unpack('V', $__astroCompiler_M, $t20)[1], unpack('V', $__astroCompiler_M, $t21)[1]);
C3548::f3548(($l4 + 24) & 0xFFFFFFFF, $l3, $t22);
$t23 = $l4 + 28; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l2 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l4 + 24; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$l1 = ord($__astroCompiler_M[$t24]);
break 10;
} while (false);
$t25 = C6182::f6182(($l2 + 8) & 0xFFFFFFFF);
$t26 = $t25; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$l1 = ord($__astroCompiler_M[$t26]);
$t27 = ((($l1 + 4294967248) & 0xFFFFFFFF) < 3);
if ($t27) { break 7; }
$t28 = ($l1 === 7);
if ($t28) { break 7; }
$t29 = $l2; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l2 + 4; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = C4167::f4167(unpack('V', $__astroCompiler_M, $t29)[1], unpack('V', $__astroCompiler_M, $t30)[1]);
C3548::f3548(($l4 + 32) & 0xFFFFFFFF, $l3, $t31);
$t32 = $l4 + 36; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l2 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l4 + 32; if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$l1 = ord($__astroCompiler_M[$t33]);
break 9;
} while (false);
$t34 = C6182::f6182(($l2 + 16) & 0xFFFFFFFF);
$t35 = $t34; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$l1 = ord($__astroCompiler_M[$t35]);
$t36 = ((($l1 + 4294967248) & 0xFFFFFFFF) < 3);
if ($t36) { break 7; }
$t37 = ($l1 === 7);
if ($t37) { break 7; }
$t38 = $l2; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = $l2 + 4; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = C4167::f4167(unpack('V', $__astroCompiler_M, $t38)[1], unpack('V', $__astroCompiler_M, $t39)[1]);
C3548::f3548(($l4 + 40) & 0xFFFFFFFF, $l3, $t40);
$t41 = $l4 + 44; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l2 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = $l4 + 40; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$l1 = ord($__astroCompiler_M[$t42]);
break 8;
} while (false);
$l1 = 3;
$t43 = C6182::f6182(($l2 + 8) & 0xFFFFFFFF);
$t44 = $t43; if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$l5 = ord($__astroCompiler_M[$t44]);
$t45 = ((($l5 + 4294967248) & 0xFFFFFFFF) < 3);
if ($t45) { break 7; }
$t46 = ($l5 === 7);
if ($t46) { break 7; }
$t47 = $l2; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = $l2 + 4; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = C4167::f4167(unpack('V', $__astroCompiler_M, $t47)[1], unpack('V', $__astroCompiler_M, $t48)[1]);
C3548::f3548(($l4 + 48) & 0xFFFFFFFF, $l3, $t49);
$t50 = $l4 + 52; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l2 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = $l4 + 48; if ($t51 < 0 || $t51 + 1 > $__astroCompiler_N) __oob($t51);
$l1 = ord($__astroCompiler_M[$t51]);
break 7;
} while (false);
$t52 = $l2; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$t53 = $l2 + 4; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = C4637::f4637(unpack('V', $__astroCompiler_M, $t52)[1], unpack('V', $__astroCompiler_M, $t53)[1]);
C3548::f3548(($l4 + 56) & 0xFFFFFFFF, $l3, $t54);
$t55 = $l4 + 60; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l2 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = $l4 + 56; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$l1 = ord($__astroCompiler_M[$t56]);
break 6;
} while (false);
C4107::f4107(($l4 + 64) & 0xFFFFFFFF, $l1, $l2);
$t57 = $l4 + 68; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l2 = unpack('V', $__astroCompiler_M, $t57)[1];
$t58 = $l4 + 64; if ($t58 < 0 || $t58 + 1 > $__astroCompiler_N) __oob($t58);
$l1 = ord($__astroCompiler_M[$t58]);
break 5;
} while (false);
$t59 = $l2; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$t60 = $l2 + 4; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$t61 = C4167::f4167(unpack('V', $__astroCompiler_M, $t59)[1], unpack('V', $__astroCompiler_M, $t60)[1]);
C3548::f3548(($l4 + 16) & 0xFFFFFFFF, $l3, $t61);
$t62 = $l4 + 20; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l2 = unpack('V', $__astroCompiler_M, $t62)[1];
$t63 = $l4 + 16; if ($t63 < 0 || $t63 + 1 > $__astroCompiler_N) __oob($t63);
$l1 = ord($__astroCompiler_M[$t63]);
break 4;
} while (false);
$l1 = 1;
break 3;
} while (false);
$l1 = 2;
break 2;
} while (false);
$l1 = 4;
} while (false);
$t64 = $l0; $t65 = $l1; if ($t64 < 0 || $t64 + 1 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255);
$t66 = $l0 + 4; $t67 = $l2; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$__astroCompiler_G0 = ($l4 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
