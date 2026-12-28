<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4306 {
public static function f4306($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l5 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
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
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l6 = ord($__astroCompiler_M[$t0]);
$t1 = ($l6 === 9);
if ($t1) { break 1; }
C5931::f5931(($l5 + 56) & 0xFFFFFFFF, $l4);
$l7 = ($l1 + 320) & 0xFFFFFFFF;
$t2 = $l5 + 60; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l8 = __mul32((unpack('V', $__astroCompiler_M, $t2)[1]), 20);
$t3 = $l5 + 56; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l9 = unpack('V', $__astroCompiler_M, $t3)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t4 = $l8;
if ($t4) { break 1; }
do {
$t5 = ($l6 + 4294967224) & 0xFFFFFFFF;
if ($t5 === 0) { break 12; } elseif ($t5 === 1) { break 16; } elseif ($t5 === 2) { break 16; } elseif ($t5 === 3) { break 13; } elseif ($t5 === 4) { break 16; } elseif ($t5 === 5) { break 14; } elseif ($t5 === 6) { break 16; } elseif ($t5 === 7) { break 16; } elseif ($t5 === 8) { break 16; } elseif ($t5 === 9) { break 15; } elseif ($t5 === 10) { break 5; } else { break 1; }
} while (false);
do {
$t6 = ($l6 + 4294967291) & 0xFFFFFFFF;
if ($t6 === 0) { break 8; } elseif ($t6 === 1) { break 16; } elseif ($t6 === 2) { break 16; } elseif ($t6 === 3) { break 16; } elseif ($t6 === 4) { break 4; } elseif ($t6 === 5) { break 5; } else { break 1; }
} while (false);
do {
$t7 = ($l6 + 4294967235) & 0xFFFFFFFF;
if ($t7 === 0) { break 10; } elseif ($t7 === 1) { break 7; } else { break 1; }
} while (false);
$t8 = ($l6 === 17);
if ($t8) { break 8; }
$t9 = ($l6 === 24);
if ($t9) { break 5; }
$t10 = ($l6 === 35);
if ($t10) { break 4; }
break 15;
} while (false);
$t11 = $l9; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l9 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = C4245::f4245(unpack('V', $__astroCompiler_M, $t11)[1], unpack('V', $__astroCompiler_M, $t12)[1]);
C3573::f3573($l7, $t13);
$l8 = ($l8 + 4294967276) & 0xFFFFFFFF;
$l9 = ($l9 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t14 = $l4 + 8; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$t15 = $l5 + 72; $t16 = unpack('P', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l4; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$t18 = $l5 + 64; $t19 = unpack('P', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
$t20 = C4225::f4225($l1, $l2, $l3, ($l5 + 64) & 0xFFFFFFFF);
$l1 = $t20;
$l9 = 34;
break 13;
} while (false);
$t21 = C4190::f4190($l1);
$l8 = $t21;
C3604::f3604($l1);
C3735::f3735($l1, $l3, 1, 1);
$l9 = 32;
$t22 = $l3 + 16; if ($t22 < 0 || $t22 + 2 > $__astroCompiler_N) __oob($t22);
$t23 = C4189::f4189($l1, $l2, $l8 & 255, 1, ((ord($__astroCompiler_M[$t22]) | (ord($__astroCompiler_M[$t22 + 1]) << 8))) & 1);
$l1 = $t23;
break 12;
} while (false);
C3604::f3604($l1);
$t24 = $l1 + 296; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$l10 = unpack('P', $__astroCompiler_M, $t24)[1];
C4112::f4112(($l5 + 84) & 0xFFFFFFFF, $l1);
$l9 = 0;
do {
$t25 = $l1 + 552; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$t26 = ((ord($__astroCompiler_M[$t25])) === 0);
if ($t26) { break 1; }
$t27 = (((($l10 & 0xFFFFFFFF)) & 255) !== 72);
if ($t27) { break 1; }
$t28 = $l1 + 296; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$t29 = C3619::f3619(ord($__astroCompiler_M[$t28]));
$t30 = ($t29 === 0);
if ($t30) { break 1; }
C4112::f4112(($l5 + 84) & 0xFFFFFFFF, $l1);
$l9 = 1;
} while (false);
C4293::f4293(($l5 + 24) & 0xFFFFFFFF, $l1, $l9, ($l5 + 84) & 0xFFFFFFFF, $l2);
$l9 = 40;
$t31 = $l5 + 28; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l1 = unpack('V', $__astroCompiler_M, $t31)[1];
break 11;
} while (false);
$t32 = $l1 + 552; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$t33 = ((ord($__astroCompiler_M[$t32])) === 0);
if ($t33) { break 9; }
break 4;
} while (false);
$t34 = C3625::f3625($l1);
$t35 = ($t34 === 0);
if ($t35) { break 8; }
C3552::f3552($l1, 5);
C3552::f3552($l1, 75);
$t36 = $l1 + 296; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
C4081::f4081(($l5 + 64) & 0xFFFFFFFF, $l1, ord($__astroCompiler_M[$t36]));
$t37 = $l5 + 72; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = $l5 + 76; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = $l1 + 548; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = C4446::f4446(unpack('V', $__astroCompiler_M, $t37)[1], unpack('V', $__astroCompiler_M, $t38)[1], $l2, unpack('V', $__astroCompiler_M, $t39)[1]);
C3542::f3542(($l5 + 8) & 0xFFFFFFFF, $l1, $t40);
$t41 = $l5 + 12; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l1 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = $l5 + 8; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$l9 = ord($__astroCompiler_M[$t42]);
break 9;
} while (false);
$t43 = $l1 + 552; if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$t44 = ((ord($__astroCompiler_M[$t43])) === 0);
if ($t44) { break 7; }
C4360::f4360(($l5 + 16) & 0xFFFFFFFF, $l1, $l2, $l3);
$l9 = 37;
$t45 = $l5 + 20; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l1 = unpack('V', $__astroCompiler_M, $t45)[1];
break 8;
} while (false);
$t46 = $l1 + 552; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$t47 = ((ord($__astroCompiler_M[$t46])) === 0);
if ($t47) { break 6; }
} while (false);
$l9 = 38;
$t48 = C4447::f4447($l1, $l2, $l3);
$l1 = $t48;
break 6;
} while (false);
$t49 = $l1 + 552; if ($t49 < 0 || $t49 + 1 > $__astroCompiler_N) __oob($t49);
$t50 = ((ord($__astroCompiler_M[$t49])) === 0);
if ($t50) { break 4; }
C4448::f4448(($l5 + 32) & 0xFFFFFFFF, $l1, $l2, $l3);
$l9 = 35;
$t51 = $l5 + 36; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l1 = unpack('V', $__astroCompiler_M, $t51)[1];
break 5;
} while (false);
$t52 = C4351::f4351($l1);
$t53 = ($t52 === 0);
if ($t53) { break 3; }
C3552::f3552($l1, 75);
$t54 = $l1 + 296; if ($t54 < 0 || $t54 + 1 > $__astroCompiler_N) __oob($t54);
C4081::f4081(($l5 + 64) & 0xFFFFFFFF, $l1, ord($__astroCompiler_M[$t54]));
$t55 = $l5 + 72; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$t56 = $l5 + 76; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$t57 = $l1 + 548; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$t58 = C4446::f4446(unpack('V', $__astroCompiler_M, $t55)[1], unpack('V', $__astroCompiler_M, $t56)[1], $l2, unpack('V', $__astroCompiler_M, $t57)[1]);
C3542::f3542(($l5 + 40) & 0xFFFFFFFF, $l1, $t58);
$t59 = $l5 + 44; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l1 = unpack('V', $__astroCompiler_M, $t59)[1];
$t60 = $l5 + 40; if ($t60 < 0 || $t60 + 1 > $__astroCompiler_N) __oob($t60);
$l9 = ord($__astroCompiler_M[$t60]);
break 4;
} while (false);
$t61 = $l1 + 552; if ($t61 < 0 || $t61 + 1 > $__astroCompiler_N) __oob($t61);
$t62 = ((ord($__astroCompiler_M[$t61])) === 0);
if ($t62) { break 2; }
$l9 = 39;
$t63 = C4449::f4449($l1, $l2, $l3);
$l1 = $t63;
break 3;
} while (false);
$t64 = $l1 + 552; if ($t64 < 0 || $t64 + 1 > $__astroCompiler_N) __oob($t64);
$t65 = ((ord($__astroCompiler_M[$t64])) === 0);
if ($t65) { break 1; }
C3604::f3604($l1);
C4314::f4314(($l5 + 48) & 0xFFFFFFFF, $l1, $l2, $l3);
$l9 = 36;
$t66 = $l5 + 52; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l1 = unpack('V', $__astroCompiler_M, $t66)[1];
break 2;
} while (false);
do {
$t67 = C4116::f4116($l1);
$t68 = $t67;
if ($t68) { break 1; }
C3520::f3520($l5, $l1);
$t69 = $l5 + 4; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$l1 = unpack('V', $__astroCompiler_M, $t69)[1];
$t70 = $l5; if ($t70 < 0 || $t70 + 1 > $__astroCompiler_N) __oob($t70);
$l9 = ord($__astroCompiler_M[$t70]);
break 2;
} while (false);
do {
$t71 = C4239::f4239($l3, 4);
$t72 = $t71;
if ($t72) { break 1; }
do {
$t73 = $l1 + 552; if ($t73 < 0 || $t73 + 1 > $__astroCompiler_N) __oob($t73);
$t74 = ord($__astroCompiler_M[$t73]);
if ($t74) { break 1; }
$l9 = 33;
$t75 = $l1 + 288; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$t76 = unpack('V', $__astroCompiler_M, $t75)[1];
$t77 = C3601::f3601($l1, 39);
$t78 = C4315::f4315($l1, $t76, $t77, 3);
$l1 = $t78;
break 3;
} while (false);
$l9 = 33;
$t79 = C4450::f4450($l1, $l2, 3, $l3);
$l1 = $t79;
break 2;
} while (false);
$l9 = 33;
$t80 = C4451::f4451($l1, $l2, $l3);
$l1 = $t80;
} while (false);
$t81 = $l0; $t82 = $l9; if ($t81 < 0 || $t81 + 1 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255);
$t83 = $l0 + 4; $t84 = $l1; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$__astroCompiler_G0 = ($l5 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
