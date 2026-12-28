<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4644 {
public static function f4644($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l7 = ($__astroCompiler_G0 - 896) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l7;
do {
do {
do {
do {
do {
do {
$t0 = $l5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 6; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 4; } elseif ($t1 === 3) { break 1; } elseif ($t1 === 4) { break 6; } elseif ($t1 === 5) { break 2; } elseif ($t1 === 6) { break 6; } elseif ($t1 === 7) { break 6; } else { break 6; }
} while (false);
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
$t2 = $l5 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l5 + 8; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l8 = ord($__astroCompiler_M[$t3]);
$t4 = ($l8 + 4294967285) & 0xFFFFFFFF;
if ($t4 === 0) { break 2; } elseif ($t4 === 1) { break 16; } elseif ($t4 === 2) { break 16; } elseif ($t4 === 3) { break 16; } elseif ($t4 === 4) { break 6; } elseif ($t4 === 5) { break 16; } elseif ($t4 === 6) { break 16; } elseif ($t4 === 7) { break 3; } elseif ($t4 === 8) { break 7; } elseif ($t4 === 9) { break 16; } elseif ($t4 === 10) { break 4; } elseif ($t4 === 11) { break 16; } elseif ($t4 === 12) { break 16; } elseif ($t4 === 13) { break 5; } else { break 1; }
} while (false);
$t5 = ($l8 + 4294967264) & 0xFFFFFFFF;
if ($t5 === 0) { break 9; } elseif ($t5 === 1) { break 10; } else { break 15; }
} while (false);
$t6 = $l5 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = (unpack('V', $__astroCompiler_M, $t6)[1]) + 20; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C4645::f4645($l0, $l1, $l2, $l3, $l4, unpack('V', $__astroCompiler_M, $t7)[1], $l6);
break 14;
} while (false);
$t8 = $l5 + 12; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l5 = unpack('V', $__astroCompiler_M, $t8)[1];
C4646::f4646($l0, $l1, $l2, $l3, $l4, ($l5 + 16) & 0xFFFFFFFF, $l6);
C4646::f4646($l0, $l1, $l2, $l3, $l4, ($l5 + 24) & 0xFFFFFFFF, $l6);
break 13;
} while (false);
$t9 = $l5 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l5 = unpack('V', $__astroCompiler_M, $t9)[1];
C4646::f4646($l0, $l1, $l2, $l3, $l4, ($l5 + 8) & 0xFFFFFFFF, $l6);
C4646::f4646($l0, $l1, $l2, $l3, $l4, ($l5 + 16) & 0xFFFFFFFF, $l6);
break 12;
} while (false);
$t10 = $l5 + 12; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l5 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l5 + 8; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ((ord($__astroCompiler_M[$t11])) + 4294967264) & 0xFFFFFFFF;
if ($t12 === 0) { break 3; } elseif ($t12 === 1) { break 4; } else { break 11; }
} while (false);
$t13 = $l5 + 12; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l8 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l8 + 24; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l5 = ((unpack('V', $__astroCompiler_M, $t14)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t15 = $l8 + 20; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l8 = unpack('V', $__astroCompiler_M, $t15)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t16 = ($l5 === 0);
if ($t16) { break 11; }
C4647::f4647($l0, $l1, $l2, $l3, $l4, $l8, $l6);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t17 = $l5 + 12; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = (unpack('V', $__astroCompiler_M, $t17)[1]) + 52; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l5 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = ($l5 === 0);
if ($t19) { break 9; }
C4645::f4645($l0, $l1, $l2, $l3, $l4, $l5, $l6);
break 9;
} while (false);
$t20 = $l5 + 12; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l8 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l8 + 16; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l5 = ((unpack('V', $__astroCompiler_M, $t21)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t22 = $l8 + 12; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l8 = unpack('V', $__astroCompiler_M, $t22)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t23 = ($l5 === 0);
if ($t23) { break 9; }
C4644::f4644($l0, $l1, $l2, $l3, $l4, $l8, $l6);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t24 = $l5 + 12; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l8 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l8 + 24; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l5 = ((unpack('V', $__astroCompiler_M, $t25)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t26 = $l8 + 20; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l8 = unpack('V', $__astroCompiler_M, $t26)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t27 = ($l5 === 0);
if ($t27) { break 8; }
C4644::f4644($l0, $l1, $l2, $l3, $l4, $l8, $l6);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t28 = $l5 + 12; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l8 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l8 + 16; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l5 = ((unpack('V', $__astroCompiler_M, $t29)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t30 = $l8 + 12; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l8 = unpack('V', $__astroCompiler_M, $t30)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t31 = ($l5 === 0);
if ($t31) { break 7; }
C4644::f4644($l0, $l1, $l2, $l3, $l4, $l8, $l6);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t32 = $l5 + 12; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l8 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l8 + 24; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l5 = ((unpack('V', $__astroCompiler_M, $t33)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t34 = $l8 + 20; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l8 = unpack('V', $__astroCompiler_M, $t34)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t35 = ($l5 === 0);
if ($t35) { break 6; }
C4644::f4644($l0, $l1, $l2, $l3, $l4, $l8, $l6);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t36 = $l5 + 4; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l5 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = $l5 + 8; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l8 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l5 + 12; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l9 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = ($l8 < $l9);
if ($t39) { break 3; }
break 4;
} while (false);
$t40 = $l5 + 4; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l8 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = $l8 + 16; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l5 = ((unpack('V', $__astroCompiler_M, $t41)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t42 = $l8 + 12; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l8 = unpack('V', $__astroCompiler_M, $t42)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t43 = ($l5 === 0);
if ($t43) { break 4; }
C4644::f4644($l0, $l1, $l2, $l3, $l4, $l8, $l6);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t44 = $l5 + 4; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l8 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = $l8 + 24; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l5 = ((unpack('V', $__astroCompiler_M, $t45)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t46 = $l8 + 20; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l8 = unpack('V', $__astroCompiler_M, $t46)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t47 = ($l5 === 0);
if ($t47) { break 3; }
C4644::f4644($l0, $l1, $l2, $l3, $l4, $l8, $l6);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C3087::f3087(($l7 + 8) & 0xFFFFFFFF, $l1, $l2, $l8, $l9, 1129956);
$t48 = $l7 + 8; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
$t49 = $l7 + 16; $t50 = unpack('P', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
__st64($__astroCompiler_M, $t49, $t50);
C7155::f7155(($l7 + 24) & 0xFFFFFFFF, 1129872, 1, $l8);
$t51 = $l7 + 60; $t52 = 10; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l7 + 52; $t54 = 111; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l7 + 56; $t56 = ($l7 + 16) & 0xFFFFFFFF; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l7 + 48; $t58 = ($l7 + 24) & 0xFFFFFFFF; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
C3967::f3967(($l7 + 36) & 0xFFFFFFFF, 1048619, ($l7 + 48) & 0xFFFFFFFF);
$t59 = $l7 + 40; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l9 = unpack('V', $__astroCompiler_M, $t59)[1];
do {
do {
do {
$t60 = $l7 + 44; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l8 = unpack('V', $__astroCompiler_M, $t60)[1];
$t61 = $l0 + 8; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l1 = unpack('V', $__astroCompiler_M, $t61)[1];
$t62 = $l1 + 16; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l2 = unpack('V', $__astroCompiler_M, $t62)[1];
$t63 = ($l8 > $l2);
if ($t63) { break 1; }
$l2 = ($l2 - $l8) & 0xFFFFFFFF;
$t64 = $l1; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$t65 = ($l2 < (unpack('V', $__astroCompiler_M, $t64)[1]));
if ($t65) { break 1; }
$t66 = $l1 + 16; $t67 = $l2; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
break 2;
} while (false);
$t68 = C7214::f7214($l0, 1, $l8);
$l2 = $t68;
$t69 = ($l2 === 0);
if ($t69) { break 2; }
} while (false);
$l1 = ($l7 + 772) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
do {
$t70 = ($l8 === 0);
if ($t70) { break 1; }
__copy($__astroCompiler_M, $l2, $l9, $l8);
} while (false);
C20::f20(($l7 + 36) & 0xFFFFFFFF);
C4550::f4550(($l7 + 48) & 0xFFFFFFFF, $l0, $l2, $l8, ($l3 & 16711680) ? 4278255873 : 4278190337, $l4);
C4551::f4551(($l7 + 620) & 0xFFFFFFFF, ($l7 + 48) & 0xFFFFFFFF);
__copy($__astroCompiler_M, $l5, $l1, 96);
C3930::f3930($l6, ($l7 + 620) & 0xFFFFFFFF);
C3765::f3765(($l7 + 868) & 0xFFFFFFFF);
C20::f20(($l7 + 24) & 0xFFFFFFFF);
break 2;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l7 + 896) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
