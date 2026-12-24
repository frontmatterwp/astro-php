<?php
namespace AstroPHP\Internal\Generated;
final class C994 {
public static function f994($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l6 = ($__astroPHP_G0 - 352) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
$l7 = $l0;
$l1 = $l1;
$l2 = $l2;
$l3 = $l3;
$l4 = $l4;
$l5 = $l5;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l0 = $l5;
$l8 = $l4;
$l4 = $l2;
$l9 = $l1;
$l5 = $l7;
do {
do {
do {
do {
$l10 = $l3;
$t0 = $l10;
if ($t0) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t1 = $l4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ((unpack('V', $__astroPHP_M, $t1)[1]) === 0);
if ($t2) { break 2; }
$l3 = $l10;
} while (false);
$l4 = $l4;
$l1 = $l9;
$l5 = $l5;
break 2;
} while (false);
$l3 = ($l10 << (2 & 31)) & 0xFFFFFFFF;
$l2 = $l5;
$l5 = 0;
$l4 = $l4;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
$l2 = $l2;
$l3 = $l3;
$l4 = $l4;
$t3 = $l4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = unpack('V', $__astroPHP_M, $t3)[1];
if ($t4) { break 2; }
$l1 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l3 = $l1;
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$t5 = $l1;
if ($t5) { continue 1; }
break 5;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t6 = ($l9 < $l5);
if ($t6) { break 1; }
$l3 = ($l10 - $l5) & 0xFFFFFFFF;
$l4 = $l4;
$l1 = ($l9 - $l5) & 0xFFFFFFFF;
$l5 = $l2;
break 2;
} while (false);
C1872::f1872($l5, $l9, $l9, 1105648);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = $l5;
$l10 = $l1;
$l7 = $l4;
$l9 = $l3;
do {
do {
do {
do {
$t7 = $l0;
if ($t7) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t8 = $l8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = ((unpack('V', $__astroPHP_M, $t8)[1]) === 0);
if ($t9) { break 2; }
$l3 = $l0;
} while (false);
$l4 = $l8;
$l1 = $l10;
$l5 = $l5;
break 2;
} while (false);
$l3 = ($l0 << (2 & 31)) & 0xFFFFFFFF;
$l2 = $l5;
$l5 = 0;
$l4 = $l8;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
$l2 = $l2;
$l3 = $l3;
$l4 = $l4;
$t10 = $l4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = unpack('V', $__astroPHP_M, $t10)[1];
if ($t11) { break 2; }
$l1 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l3 = $l1;
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$t12 = ($l1 === 0);
if ($t12) { break 5; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t13 = ($l10 < $l5);
if ($t13) { break 1; }
$l3 = ($l0 - $l5) & 0xFFFFFFFF;
$l4 = $l4;
$l1 = ($l10 - $l5) & 0xFFFFFFFF;
$l5 = $l2;
break 2;
} while (false);
C1872::f1872($l5, $l10, $l10, 1105664);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = $l5;
$l1 = $l1;
$l5 = $l4;
do {
do {
$l3 = $l3;
$t14 = ($l9 >= $l3);
if ($t14) { break 1; }
$l4 = $l3;
$l0 = $l5;
$l3 = $l9;
$l5 = $l7;
break 2;
} while (false);
$l4 = $l9;
$l0 = $l7;
$l3 = $l3;
$l5 = $l5;
} while (false);
$l2 = $l5;
$l10 = $l0;
$l0 = $l4;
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
$l3 = $l3;
$t15 = ($l3 < 33);
if ($t15) { break 1; }
$t16 = ((($l3 << (1 & 31)) & 0xFFFFFFFF) <= $l0);
if ($t16) { break 16; }
$t17 = ($l3 < 257);
if ($t17) { break 9; }
$l11 = ((__divu($l0, 3)) + 1) & 0xFFFFFFFF;
$l5 = (($l3 < $l11)) ? $l3 : $l11;
C997::f997(($l6 + 8) & 0xFFFFFFFF, $l2, $l5);
$l4 = ($l3 - $l5) & 0xFFFFFFFF;
$l9 = (($l4 < $l11)) ? $l4 : $l11;
$l4 = ($l9 + $l5) & 0xFFFFFFFF;
$t18 = ($l3 < $l4);
if ($t18) { break 2; }
C997::f997(($l6 + 24) & 0xFFFFFFFF, ($l2 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l9);
C997::f997(($l6 + 40) & 0xFFFFFFFF, ($l2 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, ($l3 - $l4) & 0xFFFFFFFF);
$t19 = ($l0 === 0);
if ($t19) { break 3; }
C997::f997(($l6 + 56) & 0xFFFFFFFF, $l10, $l11);
$l5 = ($l0 - $l11) & 0xFFFFFFFF;
$l3 = (($l5 < $l11)) ? $l5 : $l11;
$l5 = ($l3 + $l11) & 0xFFFFFFFF;
$t20 = ($l0 < $l5);
if ($t20) { break 4; }
C997::f997(($l6 + 72) & 0xFFFFFFFF, ($l10 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l3);
C997::f997(($l6 + 88) & 0xFFFFFFFF, ($l10 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, ($l0 - $l5) & 0xFFFFFFFF);
C998::f998(($l6 + 104) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF, ($l6 + 40) & 0xFFFFFFFF);
C998::f998(($l6 + 120) & 0xFFFFFFFF, ($l6 + 56) & 0xFFFFFFFF, ($l6 + 88) & 0xFFFFFFFF);
C999::f999(($l6 + 136) & 0xFFFFFFFF, ($l6 + 104) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
C999::f999(($l6 + 152) & 0xFFFFFFFF, ($l6 + 120) & 0xFFFFFFFF, ($l6 + 72) & 0xFFFFFFFF);
$t21 = $l6 + 20; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$l5 = ord($__astroPHP_M[$t21]);
$t22 = ($l5 === 1);
if ($t22) { break 10; }
$t23 = $l6 + 68; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$t24 = ord($__astroPHP_M[$t23]);
if ($t24 === 0) { break 12; } elseif ($t24 === 1) { break 10; } elseif ($t24 === 2) { break 11; } else { break 12; }
} while (false);
$t25 = ($l3 === 0);
if ($t25) { break 17; }
$l12 = ($l2 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l13 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$l14 = ($l0 << (2 & 31)) & 0xFFFFFFFF;
$l15 = ((($l13 - $l14) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l16 = ($l14 + 4) & 0xFFFFFFFF;
$l5 = 0;
$l3 = 1;
$l4 = ($l2 + 4) & 0xFFFFFFFF;
$l2 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
$l7 = $l4;
$l17 = $l3;
$l5 = $l5;
$t26 = ($l1 < $l5);
if ($t26) { break 5; }
do {
$t27 = $l2; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l3 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = ($l3 === 0);
if ($t28) { break 1; }
$l18 = ($l1 - $l5) & 0xFFFFFFFF;
$t29 = ($l0 > $l18);
if ($t29) { break 7; }
$l19 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$l20 = ($l8 + $l19) & 0xFFFFFFFF;
$t30 = $l6 + 312; $t31 = $l20; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$l21 = ($l20 + $l14) & 0xFFFFFFFF;
$t32 = $l6 + 316; $t33 = $l21; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
do {
do {
$t34 = C1849::f1849(($l6 + 312) & 0xFFFFFFFF);
$l5 = $t34;
$l5 = (($l5 < $l0)) ? $l5 : $l0;
$t35 = $l5;
if ($t35) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l30 = $l3;
do {
do {
do {
$t36 = ($l5 !== 1);
if ($t36) { break 1; }
$l31 = 0;
$l5 = 0;
break 2;
} while (false);
$l11 = $l5 & 1;
$l9 = $l5 & 4294967294;
$l3 = $l10;
$l5 = $l20;
$l32 = 0;
$l2 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
$t37 = $l5; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l3 = $l3;
$t38 = $l3; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l32 = __add64((__add64($l32, (unpack('V', $__astroPHP_M, $t37)[1]))), (__mul64((unpack('V', $__astroPHP_M, $t38)[1]), $l30)));
$t39 = $l5; $t40 = $l32; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$l4 = ($l5 + 4) & 0xFFFFFFFF;
$t41 = $l4; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = (($l3 + 4) & 0xFFFFFFFF); if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l32 = __add64((__add64((__shru64($l32, 32)), (unpack('V', $__astroPHP_M, $t41)[1]))), (__mul64((unpack('V', $__astroPHP_M, $t42)[1]), $l30)));
$t43 = $l4; $t44 = $l32; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l33 = __shru64($l32, 32);
$l32 = $l33;
$l4 = ($l2 + 2) & 0xFFFFFFFF;
$l2 = $l4;
$t45 = ($l9 !== $l4);
if ($t45) { continue 1; }
break;
}
$l31 = $l33;
$l5 = $l4;
$l32 = $l33;
$t46 = ($l11 === 0);
if ($t46) { break 2; }
} while (false);
$l5 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$l3 = ($l20 + $l5) & 0xFFFFFFFF;
$t47 = $l3; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = (($l10 + $l5) & 0xFFFFFFFF); if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l30 = __add64((__add64($l31, (unpack('V', $__astroPHP_M, $t47)[1]))), (__mul64((unpack('V', $__astroPHP_M, $t48)[1]), $l30)));
$t49 = $l3; $t50 = $l30; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$l32 = __shru64($l30, 32);
} while (false);
$l5 = ($l32 & 0xFFFFFFFF);
} while (false);
$l5 = $l5;
$t51 = ($l18 === $l0);
if ($t51) { break 8; }
$t52 = $l6 + 312; $t53 = $l21; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$l2 = ($l21 + 4) & 0xFFFFFFFF;
$t54 = $l6 + 316; $t55 = $l2; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = C1849::f1849(($l6 + 312) & 0xFFFFFFFF);
$t57 = ($t56 === 0);
if ($t57) { break 1; }
$t58 = $l21; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l3 = unpack('V', $__astroPHP_M, $t58)[1];
$l5 = ($l3 + $l5) & 0xFFFFFFFF;
$t59 = $l21; $t60 = $l5; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = ($l5 >= $l3);
if ($t61) { break 1; }
$t62 = ((($l19 + $l16) & 0xFFFFFFFF) === $l13);
if ($t62) { break 9; }
$l3 = ($l15 - $l19) & 0xFFFFFFFF;
$l5 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l3;
$l5 = $l5;
$t63 = $l5; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l3 = ((unpack('V', $__astroPHP_M, $t63)[1]) + 1) & 0xFFFFFFFF;
$t64 = $l5; $t65 = $l3; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l3;
if ($t66) { break 2; }
$l2 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l3 = $l2;
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$t67 = ($l2 === 0);
if ($t67) { break 10; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = $l17;
$l2 = (int)(($l7 === $l12));
$l9 = ($l2) ? 0 : $l7;
$l3 = ($l17 + ((int)(($l9 !== 0)))) & 0xFFFFFFFF;
$l4 = ($l7 + (($l2) ? 0 : 4)) & 0xFFFFFFFF;
$l2 = $l7;
$t68 = ($l9 === 0);
if ($t68) { break 18; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1872::f1872($l5, $l4, $l3, 1105680);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1872::f1872(0, $l11, 0, 1105696);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1872::f1872($l11, $l5, $l0, 1105712);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1872::f1872($l5, $l1, $l1, 1105824);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1105408, 19, 1105872);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1105408, 19, 1106348);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t69 = $l6 + 312; $t70 = 1; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
C979::f979(0, ($l6 + 312) & 0xFFFFFFFF, 1105888, 1105892, 75, 1105932);
throw new \RuntimeException('wasm trap: unreachable');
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
$l18 = $l3 >> (1 & 31);
$t71 = ($l0 < $l18);
if ($t71) { break 1; }
$l16 = ($l3 - $l18) & 0xFFFFFFFF;
$l15 = ($l0 - $l18) & 0xFFFFFFFF;
$l5 = ($l16 + $l15) & 0xFFFFFFFF;
$l11 = ($l5 + 1) & 0xFFFFFFFF;
do {
do {
$t72 = ($l5 <= 536870910);
if ($t72) { break 1; }
$l4 = 0;
$l0 = 1;
break 2;
} while (false);
C87::f87();
$l4 = 4;
$l0 = 1;
$l9 = ($l11 << (2 & 31)) & 0xFFFFFFFF;
$l5 = $l9;
$t73 = C86::f86($l9, 4);
$l9 = $t73;
$t74 = ($l9 === 0);
if ($t74) { break 1; }
$l4 = $l11;
$l0 = 0;
$l5 = $l9;
} while (false);
$l5 = $l5;
$l4 = $l4;
$t75 = $l0;
if ($t75) { break 2; }
$t76 = $l6 + 288; $t77 = $l11; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l6 + 284; $t79 = $l5; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l6 + 280; $t81 = $l4; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$l4 = ($l18 << (2 & 31)) & 0xFFFFFFFF;
$l22 = ($l2 + $l4) & 0xFFFFFFFF;
$l23 = ($l10 + $l4) & 0xFFFFFFFF;
C994::f994($l5, $l11, $l22, $l16, $l23, $l15);
C984::f984(($l6 + 280) & 0xFFFFFFFF);
$t82 = ($l1 < $l18);
if ($t82) { break 3; }
$t83 = $l6 + 284; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l4 = unpack('V', $__astroPHP_M, $t83)[1];
$t84 = $l6 + 288; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$t85 = $l6 + 280; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l9 = (int)(((unpack('V', $__astroPHP_M, $t85)[1]) === 4294967295));
$l5 = ($l9) ? $l4 : (unpack('V', $__astroPHP_M, $t84)[1]);
$l13 = ($l1 - $l18) & 0xFFFFFFFF;
$t86 = ($l5 > $l13);
if ($t86) { break 4; }
$l14 = ($l6 + 288) & 0xFFFFFFFF;
$l24 = ($l18 << (2 & 31)) & 0xFFFFFFFF;
$l19 = ($l8 + $l24) & 0xFFFFFFFF;
$t87 = $l6 + 312; $t88 = $l19; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255); $__astroPHP_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroPHP_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroPHP_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$l25 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$l26 = ($l19 + $l25) & 0xFFFFFFFF;
$t89 = $l6 + 316; $t90 = $l26; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
do {
$t91 = C1849::f1849(($l6 + 312) & 0xFFFFFFFF);
$l0 = $t91;
$l5 = (($l0 < $l5)) ? $l0 : $l5;
$t92 = ($l5 === 0);
if ($t92) { break 1; }
$l27 = ($l9) ? (($l4 & 1) ? $l14 : 4) : $l4;
$l4 = 0;
$l0 = 0;
do {
do {
$t93 = ($l5 === 1);
if ($t93) { break 1; }
$l28 = $l5 & 1;
$l12 = $l5 & 4294967294;
$l4 = $l27;
$l0 = $l19;
$l9 = 0;
$l7 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l0;
$l4 = $l4;
$t94 = $l4; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$l17 = unpack('V', $__astroPHP_M, $t94)[1];
$t95 = $l5; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$l0 = ($l17 + (unpack('V', $__astroPHP_M, $t95)[1])) & 0xFFFFFFFF;
$l21 = ($l0 + $l9) & 0xFFFFFFFF;
$t96 = $l5; $t97 = $l21; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$l9 = ($l5 + 4) & 0xFFFFFFFF;
$t98 = (($l4 + 4) & 0xFFFFFFFF); if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$l20 = unpack('V', $__astroPHP_M, $t98)[1];
$t99 = $l9; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$t100 = $l9;
$l9 = ($l20 + (unpack('V', $__astroPHP_M, $t99)[1])) & 0xFFFFFFFF;
$l17 = ($l9 + ((((int)(($l0 < $l17))) | ((int)(($l21 < $l0)))) & 1)) & 0xFFFFFFFF;
$t101 = $t100; $t102 = $l17; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255); $__astroPHP_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroPHP_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroPHP_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l0 = ($l5 + 8) & 0xFFFFFFFF;
$l17 = ((int)(($l9 < $l20))) | ((int)(($l17 < $l9)));
$l21 = $l17 & 1;
$l9 = $l21;
$l5 = ($l7 + 2) & 0xFFFFFFFF;
$l7 = $l5;
$t103 = ($l12 !== $l5);
if ($t103) { continue 1; }
break;
}
$l4 = $l21;
$l0 = $l5;
$l5 = $l17;
$t104 = ($l28 === 0);
if ($t104) { break 2; }
} while (false);
$l5 = ($l0 << (2 & 31)) & 0xFFFFFFFF;
$l0 = ($l19 + $l5) & 0xFFFFFFFF;
$t105 = (($l27 + $l5) & 0xFFFFFFFF); if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$l9 = unpack('V', $__astroPHP_M, $t105)[1];
$t106 = $l0; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$l5 = ($l9 + (unpack('V', $__astroPHP_M, $t106)[1])) & 0xFFFFFFFF;
$l4 = ($l5 + $l4) & 0xFFFFFFFF;
$t107 = $l0; $t108 = $l4; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$__astroPHP_M[$t107] = chr($t108 & 255); $__astroPHP_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroPHP_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroPHP_M[$t107 + 3] = chr(($t108 >> 24) & 255);
$l5 = ((int)(($l5 < $l9))) | ((int)(($l4 < $l5)));
} while (false);
$t109 = ($l5 === 0);
if ($t109) { break 1; }
$l5 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t110 = ((($l24 + $l25) & 0xFFFFFFFF) === $l5);
if ($t110) { break 1; }
$l0 = ((((($l5 - $l25) & 0xFFFFFFFF) - $l24) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l5 = $l26;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l0;
$l5 = $l5;
$t111 = $l5; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$l0 = unpack('V', $__astroPHP_M, $t111)[1];
$t112 = $l5; $t113 = ($l0 + 1) & 0xFFFFFFFF; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = ($l0 !== 4294967295);
if ($t114) { break 2; }
$l0 = ($l4 + 4294967292) & 0xFFFFFFFF;
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$t115 = $l4;
if ($t115) { continue 1; }
break;
}
} while (false);
$l3 = $l3 & 510;
$t116 = ($l1 < $l3);
if ($t116) { break 5; }
$t117 = $l6 + 284; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$l4 = unpack('V', $__astroPHP_M, $t117)[1];
$t118 = $l6 + 288; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$t119 = $l6 + 280; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$l0 = (int)(((unpack('V', $__astroPHP_M, $t119)[1]) === 4294967295));
$l5 = ($l0) ? $l4 : (unpack('V', $__astroPHP_M, $t118)[1]);
$t120 = ($l5 > (($l1 - $l3) & 0xFFFFFFFF));
if ($t120) { break 6; }
$l25 = ($l3 << (2 & 31)) & 0xFFFFFFFF;
$l12 = ($l8 + $l25) & 0xFFFFFFFF;
$t121 = $l6 + 312; $t122 = $l12; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$__astroPHP_M[$t121] = chr($t122 & 255); $__astroPHP_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroPHP_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroPHP_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$l27 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$l28 = ($l12 + $l27) & 0xFFFFFFFF;
$t123 = $l6 + 316; $t124 = $l28; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$__astroPHP_M[$t123] = chr($t124 & 255); $__astroPHP_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroPHP_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroPHP_M[$t123 + 3] = chr(($t124 >> 24) & 255);
do {
$t125 = C1849::f1849(($l6 + 312) & 0xFFFFFFFF);
$l3 = $t125;
$l5 = (($l3 < $l5)) ? $l3 : $l5;
$t126 = ($l5 === 0);
if ($t126) { break 1; }
$l26 = ($l0) ? (($l4 & 1) ? $l14 : 4) : $l4;
$l3 = 0;
$l4 = 0;
do {
do {
$t127 = ($l5 === 1);
if ($t127) { break 1; }
$l29 = $l5 & 1;
$l20 = $l5 & 4294967294;
$l3 = $l26;
$l4 = $l12;
$l0 = 0;
$l9 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l4;
$l3 = $l3;
$t128 = $l3; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$l7 = unpack('V', $__astroPHP_M, $t128)[1];
$t129 = $l5; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$l4 = ($l7 + (unpack('V', $__astroPHP_M, $t129)[1])) & 0xFFFFFFFF;
$l17 = ($l4 + $l0) & 0xFFFFFFFF;
$t130 = $l5; $t131 = $l17; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$__astroPHP_M[$t130] = chr($t131 & 255); $__astroPHP_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroPHP_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroPHP_M[$t130 + 3] = chr(($t131 >> 24) & 255);
$l0 = ($l5 + 4) & 0xFFFFFFFF;
$t132 = (($l3 + 4) & 0xFFFFFFFF); if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$l21 = unpack('V', $__astroPHP_M, $t132)[1];
$t133 = $l0; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$t134 = $l0;
$l0 = ($l21 + (unpack('V', $__astroPHP_M, $t133)[1])) & 0xFFFFFFFF;
$l7 = ($l0 + ((((int)(($l4 < $l7))) | ((int)(($l17 < $l4)))) & 1)) & 0xFFFFFFFF;
$t135 = $t134; $t136 = $l7; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$__astroPHP_M[$t135] = chr($t136 & 255); $__astroPHP_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroPHP_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroPHP_M[$t135 + 3] = chr(($t136 >> 24) & 255);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l4 = ($l5 + 8) & 0xFFFFFFFF;
$l7 = ((int)(($l0 < $l21))) | ((int)(($l7 < $l0)));
$l17 = $l7 & 1;
$l0 = $l17;
$l5 = ($l9 + 2) & 0xFFFFFFFF;
$l9 = $l5;
$t137 = ($l20 !== $l5);
if ($t137) { continue 1; }
break;
}
$l3 = $l17;
$l4 = $l5;
$l5 = $l7;
$t138 = ($l29 === 0);
if ($t138) { break 2; }
} while (false);
$l5 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$l4 = ($l12 + $l5) & 0xFFFFFFFF;
$t139 = (($l26 + $l5) & 0xFFFFFFFF); if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$l0 = unpack('V', $__astroPHP_M, $t139)[1];
$t140 = $l4; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$l5 = ($l0 + (unpack('V', $__astroPHP_M, $t140)[1])) & 0xFFFFFFFF;
$l3 = ($l5 + $l3) & 0xFFFFFFFF;
$t141 = $l4; $t142 = $l3; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$__astroPHP_M[$t141] = chr($t142 & 255); $__astroPHP_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroPHP_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroPHP_M[$t141 + 3] = chr(($t142 >> 24) & 255);
$l5 = ((int)(($l5 < $l0))) | ((int)(($l3 < $l5)));
} while (false);
$t143 = ($l5 === 0);
if ($t143) { break 1; }
$l5 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t144 = ((($l25 + $l27) & 0xFFFFFFFF) === $l5);
if ($t144) { break 1; }
$l4 = ((((($l5 - $l27) & 0xFFFFFFFF) - $l25) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l5 = $l28;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l4;
$l5 = $l5;
$t145 = $l5; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$l4 = unpack('V', $__astroPHP_M, $t145)[1];
$t146 = $l5; $t147 = ($l4 + 1) & 0xFFFFFFFF; if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$__astroPHP_M[$t146] = chr($t147 & 255); $__astroPHP_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroPHP_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroPHP_M[$t146 + 3] = chr(($t147 >> 24) & 255);
$t148 = ($l4 !== 4294967295);
if ($t148) { break 2; }
$l4 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$t149 = $l3;
if ($t149) { continue 1; }
break;
}
} while (false);
do {
do {
$t150 = $l6 + 280; if ($t150 < 0 || $t150 + 4 > $__astroPHP_N) __oob($t150);
$t151 = ((unpack('V', $__astroPHP_M, $t150)[1]) === 4294967295);
if ($t151) { break 1; }
$t152 = $l6 + 288; $t153 = 0; if ($t152 < 0 || $t152 + 4 > $__astroPHP_N) __oob($t152);
$__astroPHP_M[$t152] = chr($t153 & 255); $__astroPHP_M[$t152 + 1] = chr(($t153 >> 8) & 255); $__astroPHP_M[$t152 + 2] = chr(($t153 >> 16) & 255); $__astroPHP_M[$t152 + 3] = chr(($t153 >> 24) & 255);
break 2;
} while (false);
$t154 = $l6 + 284; $t155 = 0; if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
$__astroPHP_M[$t154] = chr($t155 & 255); $__astroPHP_M[$t154 + 1] = chr(($t155 >> 8) & 255); $__astroPHP_M[$t154 + 2] = chr(($t155 >> 16) & 255); $__astroPHP_M[$t154 + 3] = chr(($t155 >> 24) & 255);
} while (false);
C987::f987(($l6 + 280) & 0xFFFFFFFF, $l11);
$t156 = $l6 + 284; if ($t156 < 0 || $t156 + 4 > $__astroPHP_N) __oob($t156);
$l5 = unpack('V', $__astroPHP_M, $t156)[1];
$t157 = $l6 + 280; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$l3 = (int)(((unpack('V', $__astroPHP_M, $t157)[1]) === 4294967295));
$t158 = $l6 + 288; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
C994::f994(($l3) ? (($l5 & 1) ? $l14 : 4) : $l5, ($l3) ? $l5 : (unpack('V', $__astroPHP_M, $t158)[1]), $l2, $l18, $l10, $l18);
C984::f984(($l6 + 280) & 0xFFFFFFFF);
$t159 = $l6 + 284; if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
$l5 = unpack('V', $__astroPHP_M, $t159)[1];
$t160 = $l6 + 288; if ($t160 < 0 || $t160 + 4 > $__astroPHP_N) __oob($t160);
$t161 = $l6 + 280; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$l4 = (int)(((unpack('V', $__astroPHP_M, $t161)[1]) === 4294967295));
$l12 = ($l4) ? $l5 : (unpack('V', $__astroPHP_M, $t160)[1]);
$t162 = ($l12 > $l1);
if ($t162) { break 7; }
$t163 = $l6 + 312; $t164 = $l8; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$__astroPHP_M[$t163] = chr($t164 & 255); $__astroPHP_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroPHP_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroPHP_M[$t163 + 3] = chr(($t164 >> 24) & 255);
$l27 = ($l8 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t165 = $l6 + 316; $t166 = $l27; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$__astroPHP_M[$t165] = chr($t166 & 255); $__astroPHP_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroPHP_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroPHP_M[$t165 + 3] = chr(($t166 >> 24) & 255);
do {
$t167 = C1849::f1849(($l6 + 312) & 0xFFFFFFFF);
$l3 = $t167;
$l3 = (($l3 < $l12)) ? $l3 : $l12;
$t168 = ($l3 === 0);
if ($t168) { break 1; }
$l25 = ($l4) ? (($l5 & 1) ? $l14 : 4) : $l5;
$l5 = 0;
$l4 = 0;
do {
do {
$t169 = ($l3 === 1);
if ($t169) { break 1; }
$l26 = $l3 & 1;
$l20 = $l3 & 4294967294;
$l3 = $l25;
$l5 = $l8;
$l0 = 0;
$l9 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
$l3 = $l3;
$t170 = $l3; if ($t170 < 0 || $t170 + 4 > $__astroPHP_N) __oob($t170);
$l7 = unpack('V', $__astroPHP_M, $t170)[1];
$t171 = $l5; if ($t171 < 0 || $t171 + 4 > $__astroPHP_N) __oob($t171);
$l4 = ($l7 + (unpack('V', $__astroPHP_M, $t171)[1])) & 0xFFFFFFFF;
$l17 = ($l4 + $l0) & 0xFFFFFFFF;
$t172 = $l5; $t173 = $l17; if ($t172 < 0 || $t172 + 4 > $__astroPHP_N) __oob($t172);
$__astroPHP_M[$t172] = chr($t173 & 255); $__astroPHP_M[$t172 + 1] = chr(($t173 >> 8) & 255); $__astroPHP_M[$t172 + 2] = chr(($t173 >> 16) & 255); $__astroPHP_M[$t172 + 3] = chr(($t173 >> 24) & 255);
$l0 = ($l5 + 4) & 0xFFFFFFFF;
$t174 = (($l3 + 4) & 0xFFFFFFFF); if ($t174 < 0 || $t174 + 4 > $__astroPHP_N) __oob($t174);
$l21 = unpack('V', $__astroPHP_M, $t174)[1];
$t175 = $l0; if ($t175 < 0 || $t175 + 4 > $__astroPHP_N) __oob($t175);
$t176 = $l0;
$l0 = ($l21 + (unpack('V', $__astroPHP_M, $t175)[1])) & 0xFFFFFFFF;
$l4 = ($l0 + ((((int)(($l4 < $l7))) | ((int)(($l17 < $l4)))) & 1)) & 0xFFFFFFFF;
$t177 = $t176; $t178 = $l4; if ($t177 < 0 || $t177 + 4 > $__astroPHP_N) __oob($t177);
$__astroPHP_M[$t177] = chr($t178 & 255); $__astroPHP_M[$t177 + 1] = chr(($t178 >> 8) & 255); $__astroPHP_M[$t177 + 2] = chr(($t178 >> 16) & 255); $__astroPHP_M[$t177 + 3] = chr(($t178 >> 24) & 255);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l7 = ((int)(($l0 < $l21))) | ((int)(($l4 < $l0)));
$l17 = $l7 & 1;
$l0 = $l17;
$l4 = ($l9 + 2) & 0xFFFFFFFF;
$l9 = $l4;
$t179 = ($l20 !== $l4);
if ($t179) { continue 1; }
break;
}
$l5 = $l17;
$l4 = $l4;
$l3 = $l7;
$t180 = ($l26 === 0);
if ($t180) { break 2; }
} while (false);
$l3 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$l4 = ($l8 + $l3) & 0xFFFFFFFF;
$t181 = (($l25 + $l3) & 0xFFFFFFFF); if ($t181 < 0 || $t181 + 4 > $__astroPHP_N) __oob($t181);
$l0 = unpack('V', $__astroPHP_M, $t181)[1];
$t182 = $l4; if ($t182 < 0 || $t182 + 4 > $__astroPHP_N) __oob($t182);
$l3 = ($l0 + (unpack('V', $__astroPHP_M, $t182)[1])) & 0xFFFFFFFF;
$l5 = ($l3 + $l5) & 0xFFFFFFFF;
$t183 = $l4; $t184 = $l5; if ($t183 < 0 || $t183 + 4 > $__astroPHP_N) __oob($t183);
$__astroPHP_M[$t183] = chr($t184 & 255); $__astroPHP_M[$t183 + 1] = chr(($t184 >> 8) & 255); $__astroPHP_M[$t183 + 2] = chr(($t184 >> 16) & 255); $__astroPHP_M[$t183 + 3] = chr(($t184 >> 24) & 255);
$l3 = ((int)(($l3 < $l0))) | ((int)(($l5 < $l3)));
} while (false);
$t185 = ($l3 === 0);
if ($t185) { break 1; }
$t186 = ($l12 === $l1);
if ($t186) { break 1; }
$l4 = ((((($l1 << (2 & 31)) & 0xFFFFFFFF) - (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l5 = $l27;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l4;
$l5 = $l5;
$t187 = $l5; if ($t187 < 0 || $t187 + 4 > $__astroPHP_N) __oob($t187);
$l4 = unpack('V', $__astroPHP_M, $t187)[1];
$t188 = $l5; $t189 = ($l4 + 1) & 0xFFFFFFFF; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$__astroPHP_M[$t188] = chr($t189 & 255); $__astroPHP_M[$t188 + 1] = chr(($t189 >> 8) & 255); $__astroPHP_M[$t188 + 2] = chr(($t189 >> 16) & 255); $__astroPHP_M[$t188 + 3] = chr(($t189 >> 24) & 255);
$t190 = ($l4 !== 4294967295);
if ($t190) { break 2; }
$l4 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$t191 = $l3;
if ($t191) { continue 1; }
break;
}
} while (false);
$t192 = $l6 + 284; if ($t192 < 0 || $t192 + 4 > $__astroPHP_N) __oob($t192);
$l3 = unpack('V', $__astroPHP_M, $t192)[1];
$t193 = $l6 + 288; if ($t193 < 0 || $t193 + 4 > $__astroPHP_N) __oob($t193);
$t194 = $l6 + 280; if ($t194 < 0 || $t194 + 4 > $__astroPHP_N) __oob($t194);
$l0 = (int)(((unpack('V', $__astroPHP_M, $t194)[1]) === 4294967295));
$l5 = ($l0) ? $l3 : (unpack('V', $__astroPHP_M, $t193)[1]);
$t195 = ($l5 > $l13);
if ($t195) { break 8; }
$t196 = $l6 + 312; $t197 = $l19; if ($t196 < 0 || $t196 + 4 > $__astroPHP_N) __oob($t196);
$__astroPHP_M[$t196] = chr($t197 & 255); $__astroPHP_M[$t196 + 1] = chr(($t197 >> 8) & 255); $__astroPHP_M[$t196 + 2] = chr(($t197 >> 16) & 255); $__astroPHP_M[$t196 + 3] = chr(($t197 >> 24) & 255);
$l20 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$l25 = ($l19 + $l20) & 0xFFFFFFFF;
$t198 = $l6 + 316; $t199 = $l25; if ($t198 < 0 || $t198 + 4 > $__astroPHP_N) __oob($t198);
$__astroPHP_M[$t198] = chr($t199 & 255); $__astroPHP_M[$t198 + 1] = chr(($t199 >> 8) & 255); $__astroPHP_M[$t198 + 2] = chr(($t199 >> 16) & 255); $__astroPHP_M[$t198 + 3] = chr(($t199 >> 24) & 255);
do {
$t200 = C1849::f1849(($l6 + 312) & 0xFFFFFFFF);
$l4 = $t200;
$l5 = (($l4 < $l5)) ? $l4 : $l5;
$t201 = ($l5 === 0);
if ($t201) { break 1; }
$l12 = ($l0) ? (($l3 & 1) ? $l14 : 4) : $l3;
$l3 = 0;
$l4 = 0;
do {
do {
$t202 = ($l5 === 1);
if ($t202) { break 1; }
$l27 = $l5 & 1;
$l21 = $l5 & 4294967294;
$l3 = $l12;
$l5 = $l19;
$l0 = 0;
$l9 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
$l3 = $l3;
$t203 = $l3; if ($t203 < 0 || $t203 + 4 > $__astroPHP_N) __oob($t203);
$l8 = unpack('V', $__astroPHP_M, $t203)[1];
$t204 = $l5; if ($t204 < 0 || $t204 + 4 > $__astroPHP_N) __oob($t204);
$l4 = ($l8 + (unpack('V', $__astroPHP_M, $t204)[1])) & 0xFFFFFFFF;
$l7 = ($l4 + $l0) & 0xFFFFFFFF;
$t205 = $l5; $t206 = $l7; if ($t205 < 0 || $t205 + 4 > $__astroPHP_N) __oob($t205);
$__astroPHP_M[$t205] = chr($t206 & 255); $__astroPHP_M[$t205 + 1] = chr(($t206 >> 8) & 255); $__astroPHP_M[$t205 + 2] = chr(($t206 >> 16) & 255); $__astroPHP_M[$t205 + 3] = chr(($t206 >> 24) & 255);
$l0 = ($l5 + 4) & 0xFFFFFFFF;
$t207 = (($l3 + 4) & 0xFFFFFFFF); if ($t207 < 0 || $t207 + 4 > $__astroPHP_N) __oob($t207);
$l17 = unpack('V', $__astroPHP_M, $t207)[1];
$t208 = $l0; if ($t208 < 0 || $t208 + 4 > $__astroPHP_N) __oob($t208);
$t209 = $l0;
$l0 = ($l17 + (unpack('V', $__astroPHP_M, $t208)[1])) & 0xFFFFFFFF;
$l4 = ($l0 + ((((int)(($l4 < $l8))) | ((int)(($l7 < $l4)))) & 1)) & 0xFFFFFFFF;
$t210 = $t209; $t211 = $l4; if ($t210 < 0 || $t210 + 4 > $__astroPHP_N) __oob($t210);
$__astroPHP_M[$t210] = chr($t211 & 255); $__astroPHP_M[$t210 + 1] = chr(($t211 >> 8) & 255); $__astroPHP_M[$t210 + 2] = chr(($t211 >> 16) & 255); $__astroPHP_M[$t210 + 3] = chr(($t211 >> 24) & 255);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l8 = ((int)(($l0 < $l17))) | ((int)(($l4 < $l0)));
$l7 = $l8 & 1;
$l0 = $l7;
$l4 = ($l9 + 2) & 0xFFFFFFFF;
$l9 = $l4;
$t212 = ($l21 !== $l4);
if ($t212) { continue 1; }
break;
}
$l3 = $l7;
$l4 = $l4;
$l5 = $l8;
$t213 = ($l27 === 0);
if ($t213) { break 2; }
} while (false);
$l5 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$l4 = ($l19 + $l5) & 0xFFFFFFFF;
$t214 = (($l12 + $l5) & 0xFFFFFFFF); if ($t214 < 0 || $t214 + 4 > $__astroPHP_N) __oob($t214);
$l0 = unpack('V', $__astroPHP_M, $t214)[1];
$t215 = $l4; if ($t215 < 0 || $t215 + 4 > $__astroPHP_N) __oob($t215);
$l5 = ($l0 + (unpack('V', $__astroPHP_M, $t215)[1])) & 0xFFFFFFFF;
$l3 = ($l5 + $l3) & 0xFFFFFFFF;
$t216 = $l4; $t217 = $l3; if ($t216 < 0 || $t216 + 4 > $__astroPHP_N) __oob($t216);
$__astroPHP_M[$t216] = chr($t217 & 255); $__astroPHP_M[$t216 + 1] = chr(($t217 >> 8) & 255); $__astroPHP_M[$t216 + 2] = chr(($t217 >> 16) & 255); $__astroPHP_M[$t216 + 3] = chr(($t217 >> 24) & 255);
$l5 = ((int)(($l5 < $l0))) | ((int)(($l3 < $l5)));
} while (false);
$t218 = ($l5 === 0);
if ($t218) { break 1; }
$l5 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t219 = ((($l24 + $l20) & 0xFFFFFFFF) === $l5);
if ($t219) { break 1; }
$l4 = ((((($l5 - $l20) & 0xFFFFFFFF) - $l24) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l5 = $l25;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l4;
$l5 = $l5;
$t220 = $l5; if ($t220 < 0 || $t220 + 4 > $__astroPHP_N) __oob($t220);
$l4 = unpack('V', $__astroPHP_M, $t220)[1];
$t221 = $l5; $t222 = ($l4 + 1) & 0xFFFFFFFF; if ($t221 < 0 || $t221 + 4 > $__astroPHP_N) __oob($t221);
$__astroPHP_M[$t221] = chr($t222 & 255); $__astroPHP_M[$t221 + 1] = chr(($t222 >> 8) & 255); $__astroPHP_M[$t221 + 2] = chr(($t222 >> 16) & 255); $__astroPHP_M[$t221 + 3] = chr(($t222 >> 24) & 255);
$t223 = ($l4 !== 4294967295);
if ($t223) { break 2; }
$l4 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$t224 = $l3;
if ($t224) { continue 1; }
break;
}
} while (false);
C1000::f1000(($l6 + 312) & 0xFFFFFFFF, $l22, $l16, $l2, $l18);
$t225 = $l6 + 312; if ($t225 < 0 || $t225 + 1 > $__astroPHP_N) __oob($t225);
$l3 = ord($__astroPHP_M[$t225]);
$t226 = $l6 + 324; if ($t226 < 0 || $t226 + 4 > $__astroPHP_N) __oob($t226);
$t227 = $l6 + 304; $t228 = unpack('V', $__astroPHP_M, $t226)[1]; if ($t227 < 0 || $t227 + 4 > $__astroPHP_N) __oob($t227);
$__astroPHP_M[$t227] = chr($t228 & 255); $__astroPHP_M[$t227 + 1] = chr(($t228 >> 8) & 255); $__astroPHP_M[$t227 + 2] = chr(($t228 >> 16) & 255); $__astroPHP_M[$t227 + 3] = chr(($t228 >> 24) & 255);
$t229 = $l6 + 316; if ($t229 < 0 || $t229 + 8 > $__astroPHP_N) __oob($t229);
$t230 = $l6 + 296; $t231 = unpack('P', $__astroPHP_M, $t229)[1]; if ($t230 < 0 || $t230 + 8 > $__astroPHP_N) __oob($t230);
__st64($__astroPHP_M, $t230, $t231);
C1000::f1000(($l6 + 312) & 0xFFFFFFFF, $l23, $l15, $l10, $l18);
$t232 = $l6 + 312; if ($t232 < 0 || $t232 + 1 > $__astroPHP_N) __oob($t232);
$l2 = ord($__astroPHP_M[$t232]);
$t233 = $l6 + 324; if ($t233 < 0 || $t233 + 4 > $__astroPHP_N) __oob($t233);
$t234 = $l6 + 344; $t235 = unpack('V', $__astroPHP_M, $t233)[1]; if ($t234 < 0 || $t234 + 4 > $__astroPHP_N) __oob($t234);
$__astroPHP_M[$t234] = chr($t235 & 255); $__astroPHP_M[$t234 + 1] = chr(($t235 >> 8) & 255); $__astroPHP_M[$t234 + 2] = chr(($t235 >> 16) & 255); $__astroPHP_M[$t234 + 3] = chr(($t235 >> 24) & 255);
$t236 = $l6 + 316; if ($t236 < 0 || $t236 + 8 > $__astroPHP_N) __oob($t236);
$t237 = $l6 + 336; $t238 = unpack('P', $__astroPHP_M, $t236)[1]; if ($t237 < 0 || $t237 + 8 > $__astroPHP_N) __oob($t237);
__st64($__astroPHP_M, $t237, $t238);
$l5 = 1;
do {
$t239 = ($l3 === 1);
if ($t239) { break 1; }
$l5 = $l2;
do {
do {
do {
$t240 = $l2;
if ($t240 === 0) { break 1; } elseif ($t240 === 1) { break 4; } elseif ($t240 === 2) { break 2; } else { break 1; }
} while (false);
$t241 = $l3;
if ($t241) { break 2; }
$l5 = 2;
break 3;
} while (false);
$t242 = ($l3 === 0);
if ($t242) { break 1; }
$l5 = 2;
break 2;
} while (false);
$l5 = 0;
} while (false);
do {
do {
$t243 = $l5;
if ($t243 === 0) { break 1; } elseif ($t243 === 1) { break 11; } elseif ($t243 === 2) { break 2; } else { break 1; }
} while (false);
do {
do {
$t244 = $l6 + 296; if ($t244 < 0 || $t244 + 4 > $__astroPHP_N) __oob($t244);
$t245 = ((unpack('V', $__astroPHP_M, $t244)[1]) === 4294967295);
if ($t245) { break 1; }
$t246 = $l6 + 304; if ($t246 < 0 || $t246 + 4 > $__astroPHP_N) __oob($t246);
$l5 = unpack('V', $__astroPHP_M, $t246)[1];
$t247 = $l6 + 300; if ($t247 < 0 || $t247 + 4 > $__astroPHP_N) __oob($t247);
$l3 = unpack('V', $__astroPHP_M, $t247)[1];
break 2;
} while (false);
do {
$t248 = $l6 + 300; if ($t248 < 0 || $t248 + 4 > $__astroPHP_N) __oob($t248);
$t249 = ((unpack('V', $__astroPHP_M, $t248)[1]) === 1);
if ($t249) { break 1; }
$l5 = 0;
$l3 = 4;
break 2;
} while (false);
$l5 = 1;
$l3 = ($l6 + 304) & 0xFFFFFFFF;
} while (false);
$l3 = $l3;
$l5 = $l5;
do {
do {
$t250 = $l6 + 336; if ($t250 < 0 || $t250 + 4 > $__astroPHP_N) __oob($t250);
$t251 = ((unpack('V', $__astroPHP_M, $t250)[1]) === 4294967295);
if ($t251) { break 1; }
$t252 = $l6 + 344; if ($t252 < 0 || $t252 + 4 > $__astroPHP_N) __oob($t252);
$l2 = unpack('V', $__astroPHP_M, $t252)[1];
$t253 = $l6 + 340; if ($t253 < 0 || $t253 + 4 > $__astroPHP_N) __oob($t253);
$l4 = unpack('V', $__astroPHP_M, $t253)[1];
break 2;
} while (false);
do {
$t254 = $l6 + 340; if ($t254 < 0 || $t254 + 4 > $__astroPHP_N) __oob($t254);
$t255 = ((unpack('V', $__astroPHP_M, $t254)[1]) === 1);
if ($t255) { break 1; }
$l2 = 0;
$l4 = 4;
break 2;
} while (false);
$l2 = 1;
$l4 = ($l6 + 344) & 0xFFFFFFFF;
} while (false);
C994::f994($l19, $l13, $l3, $l5, $l4, $l2);
break 10;
} while (false);
do {
do {
$t256 = $l6 + 280; if ($t256 < 0 || $t256 + 4 > $__astroPHP_N) __oob($t256);
$t257 = ((unpack('V', $__astroPHP_M, $t256)[1]) === 4294967295);
if ($t257) { break 1; }
$t258 = $l6 + 288; $t259 = 0; if ($t258 < 0 || $t258 + 4 > $__astroPHP_N) __oob($t258);
$__astroPHP_M[$t258] = chr($t259 & 255); $__astroPHP_M[$t258 + 1] = chr(($t259 >> 8) & 255); $__astroPHP_M[$t258 + 2] = chr(($t259 >> 16) & 255); $__astroPHP_M[$t258 + 3] = chr(($t259 >> 24) & 255);
break 2;
} while (false);
$t260 = $l6 + 284; $t261 = 0; if ($t260 < 0 || $t260 + 4 > $__astroPHP_N) __oob($t260);
$__astroPHP_M[$t260] = chr($t261 & 255); $__astroPHP_M[$t260 + 1] = chr(($t261 >> 8) & 255); $__astroPHP_M[$t260 + 2] = chr(($t261 >> 16) & 255); $__astroPHP_M[$t260 + 3] = chr(($t261 >> 24) & 255);
} while (false);
C987::f987(($l6 + 280) & 0xFFFFFFFF, $l11);
$t262 = $l6 + 284; if ($t262 < 0 || $t262 + 4 > $__astroPHP_N) __oob($t262);
$l5 = unpack('V', $__astroPHP_M, $t262)[1];
$l0 = ($l5 & 1) ? $l14 : 4;
$t263 = $l6 + 280; if ($t263 < 0 || $t263 + 4 > $__astroPHP_N) __oob($t263);
$l3 = (int)(((unpack('V', $__astroPHP_M, $t263)[1]) === 4294967295));
$t264 = $l6 + 288; if ($t264 < 0 || $t264 + 4 > $__astroPHP_N) __oob($t264);
$l9 = unpack('V', $__astroPHP_M, $t264)[1];
do {
do {
$t265 = $l6 + 296; if ($t265 < 0 || $t265 + 4 > $__astroPHP_N) __oob($t265);
$t266 = ((unpack('V', $__astroPHP_M, $t265)[1]) === 4294967295);
if ($t266) { break 1; }
$t267 = $l6 + 304; if ($t267 < 0 || $t267 + 4 > $__astroPHP_N) __oob($t267);
$l2 = unpack('V', $__astroPHP_M, $t267)[1];
$t268 = $l6 + 300; if ($t268 < 0 || $t268 + 4 > $__astroPHP_N) __oob($t268);
$l4 = unpack('V', $__astroPHP_M, $t268)[1];
break 2;
} while (false);
$l2 = 0;
$l4 = 4;
$t269 = $l6 + 300; if ($t269 < 0 || $t269 + 4 > $__astroPHP_N) __oob($t269);
$t270 = ((unpack('V', $__astroPHP_M, $t269)[1]) !== 1);
if ($t270) { break 1; }
$l2 = 1;
$l4 = ($l6 + 304) & 0xFFFFFFFF;
} while (false);
$l4 = $l4;
$l2 = $l2;
$l0 = ($l3) ? $l0 : $l5;
$l5 = ($l3) ? $l5 : $l9;
do {
do {
$t271 = $l6 + 336; if ($t271 < 0 || $t271 + 4 > $__astroPHP_N) __oob($t271);
$t272 = ((unpack('V', $__astroPHP_M, $t271)[1]) === 4294967295);
if ($t272) { break 1; }
$t273 = $l6 + 344; if ($t273 < 0 || $t273 + 4 > $__astroPHP_N) __oob($t273);
$l3 = unpack('V', $__astroPHP_M, $t273)[1];
$t274 = $l6 + 340; if ($t274 < 0 || $t274 + 4 > $__astroPHP_N) __oob($t274);
$l9 = unpack('V', $__astroPHP_M, $t274)[1];
break 2;
} while (false);
do {
$t275 = $l6 + 340; if ($t275 < 0 || $t275 + 4 > $__astroPHP_N) __oob($t275);
$t276 = ((unpack('V', $__astroPHP_M, $t275)[1]) === 1);
if ($t276) { break 1; }
$l3 = 0;
$l9 = 4;
break 2;
} while (false);
$l3 = 1;
$l9 = ($l6 + 344) & 0xFFFFFFFF;
} while (false);
C994::f994($l0, $l5, $l4, $l2, $l9, $l3);
C984::f984(($l6 + 280) & 0xFFFFFFFF);
$t277 = $l6 + 280; if ($t277 < 0 || $t277 + 4 > $__astroPHP_N) __oob($t277);
$l3 = unpack('V', $__astroPHP_M, $t277)[1];
$t278 = $l6 + 288; if ($t278 < 0 || $t278 + 4 > $__astroPHP_N) __oob($t278);
$l2 = unpack('V', $__astroPHP_M, $t278)[1];
$t279 = $l6 + 284; if ($t279 < 0 || $t279 + 4 > $__astroPHP_N) __oob($t279);
$l5 = unpack('V', $__astroPHP_M, $t279)[1];
$t280 = $l6 + 312; $t281 = $l19; if ($t280 < 0 || $t280 + 4 > $__astroPHP_N) __oob($t280);
$__astroPHP_M[$t280] = chr($t281 & 255); $__astroPHP_M[$t280 + 1] = chr(($t281 >> 8) & 255); $__astroPHP_M[$t280 + 2] = chr(($t281 >> 16) & 255); $__astroPHP_M[$t280 + 3] = chr(($t281 >> 24) & 255);
$l3 = (int)(($l3 === 4294967295));
$l18 = ($l3) ? $l5 : $l2;
$l20 = (($l13 < $l18)) ? $l13 : $l18;
$l11 = ($l20 << (2 & 31)) & 0xFFFFFFFF;
$l16 = ($l19 + $l11) & 0xFFFFFFFF;
$t282 = $l6 + 316; $t283 = $l16; if ($t282 < 0 || $t282 + 4 > $__astroPHP_N) __oob($t282);
$__astroPHP_M[$t282] = chr($t283 & 255); $__astroPHP_M[$t282 + 1] = chr(($t283 >> 8) & 255); $__astroPHP_M[$t282 + 2] = chr(($t283 >> 16) & 255); $__astroPHP_M[$t282 + 3] = chr(($t283 >> 24) & 255);
$l12 = ($l3) ? (($l5 & 1) ? $l14 : 4) : $l5;
do {
do {
$t284 = C1849::f1849(($l6 + 312) & 0xFFFFFFFF);
$l5 = $t284;
$l5 = (($l5 < $l20)) ? $l5 : $l20;
$t285 = ($l5 === 0);
if ($t285) { break 1; }
$l3 = 0;
$l2 = 0;
do {
do {
$t286 = ($l5 === 1);
if ($t286) { break 1; }
$l14 = $l5 & 1;
$l21 = $l5 & 4294967294;
$l3 = $l12;
$l2 = $l19;
$l4 = 0;
$l0 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l2;
$t287 = $l5; if ($t287 < 0 || $t287 + 4 > $__astroPHP_N) __oob($t287);
$l2 = unpack('V', $__astroPHP_M, $t287)[1];
$l3 = $l3;
$t288 = $l3; if ($t288 < 0 || $t288 + 4 > $__astroPHP_N) __oob($t288);
$l9 = unpack('V', $__astroPHP_M, $t288)[1];
$l8 = ($l2 - $l9) & 0xFFFFFFFF;
$l4 = $l4;
$t289 = $l5; $t290 = ($l8 - $l4) & 0xFFFFFFFF; if ($t289 < 0 || $t289 + 4 > $__astroPHP_N) __oob($t289);
$__astroPHP_M[$t289] = chr($t290 & 255); $__astroPHP_M[$t289 + 1] = chr(($t290 >> 8) & 255); $__astroPHP_M[$t289 + 2] = chr(($t290 >> 16) & 255); $__astroPHP_M[$t289 + 3] = chr(($t290 >> 24) & 255);
$l10 = ($l5 + 4) & 0xFFFFFFFF;
$t291 = $l10; if ($t291 < 0 || $t291 + 4 > $__astroPHP_N) __oob($t291);
$t292 = $l10;
$l10 = unpack('V', $__astroPHP_M, $t291)[1];
$t293 = (($l3 + 4) & 0xFFFFFFFF); if ($t293 < 0 || $t293 + 4 > $__astroPHP_N) __oob($t293);
$l7 = unpack('V', $__astroPHP_M, $t293)[1];
$l17 = ($l10 - $l7) & 0xFFFFFFFF;
$l4 = ((int)(($l2 < $l9))) | ((int)(($l8 < $l4)));
$t294 = $t292; $t295 = ($l17 - $l4) & 0xFFFFFFFF; if ($t294 < 0 || $t294 + 4 > $__astroPHP_N) __oob($t294);
$__astroPHP_M[$t294] = chr($t295 & 255); $__astroPHP_M[$t294 + 1] = chr(($t295 >> 8) & 255); $__astroPHP_M[$t294 + 2] = chr(($t295 >> 16) & 255); $__astroPHP_M[$t294 + 3] = chr(($t295 >> 24) & 255);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l2 = ($l5 + 8) & 0xFFFFFFFF;
$l9 = ((int)(($l10 < $l7))) | ((int)(($l17 < $l4)));
$l4 = $l9;
$l5 = ($l0 + 2) & 0xFFFFFFFF;
$l0 = $l5;
$t296 = ($l21 !== $l5);
if ($t296) { continue 1; }
break;
}
$l3 = $l9;
$l2 = $l5;
$l5 = $l9;
$t297 = ($l14 === 0);
if ($t297) { break 2; }
} while (false);
$l5 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
$l2 = ($l19 + $l5) & 0xFFFFFFFF;
$t298 = $l2; if ($t298 < 0 || $t298 + 4 > $__astroPHP_N) __oob($t298);
$t299 = $l2;
$l2 = unpack('V', $__astroPHP_M, $t298)[1];
$t300 = (($l12 + $l5) & 0xFFFFFFFF); if ($t300 < 0 || $t300 + 4 > $__astroPHP_N) __oob($t300);
$l5 = unpack('V', $__astroPHP_M, $t300)[1];
$l4 = ($l2 - $l5) & 0xFFFFFFFF;
$l3 = $l3;
$t301 = $t299; $t302 = ($l4 - $l3) & 0xFFFFFFFF; if ($t301 < 0 || $t301 + 4 > $__astroPHP_N) __oob($t301);
$__astroPHP_M[$t301] = chr($t302 & 255); $__astroPHP_M[$t301 + 1] = chr(($t302 >> 8) & 255); $__astroPHP_M[$t301 + 2] = chr(($t302 >> 16) & 255); $__astroPHP_M[$t301 + 3] = chr(($t302 >> 24) & 255);
$l5 = ((int)(($l2 < $l5))) | ((int)(($l4 < $l3)));
} while (false);
$t303 = ($l5 === 0);
if ($t303) { break 1; }
$l5 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t304 = ((($l24 + $l11) & 0xFFFFFFFF) === $l5);
if ($t304) { break 2; }
$l3 = ((($l5 - $l11) & 0xFFFFFFFF) - $l24) & 0xFFFFFFFF;
$l5 = $l16;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l3;
$l5 = $l5;
$t305 = $l5; if ($t305 < 0 || $t305 + 4 > $__astroPHP_N) __oob($t305);
$l3 = unpack('V', $__astroPHP_M, $t305)[1];
$t306 = $l5; $t307 = ($l3 + 4294967295) & 0xFFFFFFFF; if ($t306 < 0 || $t306 + 4 > $__astroPHP_N) __oob($t306);
$__astroPHP_M[$t306] = chr($t307 & 255); $__astroPHP_M[$t306 + 1] = chr(($t307 >> 8) & 255); $__astroPHP_M[$t306 + 2] = chr(($t307 >> 16) & 255); $__astroPHP_M[$t306 + 3] = chr(($t307 >> 24) & 255);
$t308 = $l3;
if ($t308) { break 2; }
$l2 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l3 = $l2;
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$t309 = ($l2 === 0);
if ($t309) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t310 = ($l18 <= $l13);
if ($t310) { break 10; }
$l5 = ((($l18 << (2 & 31)) & 0xFFFFFFFF) - (($l20 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l3 = ($l12 + $l11) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
$l3 = $l3;
$t311 = $l3; if ($t311 < 0 || $t311 + 4 > $__astroPHP_N) __oob($t311);
$t312 = unpack('V', $__astroPHP_M, $t311)[1];
if ($t312) { break 2; }
$l2 = ($l5 + 4294967292) & 0xFFFFFFFF;
$l5 = $l2;
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$t313 = ($l2 === 0);
if ($t313) { break 11; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1105512, 105, 1105564);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1105408, 19, 1105760);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1851::f1851($l4, $l5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1872::f1872($l18, $l1, $l1, 1105776);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1105408, 19, 1106348);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1872::f1872($l3, $l1, $l1, 1105792);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1105408, 19, 1106348);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1105408, 19, 1106348);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1105408, 19, 1106348);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t314 = $l6 + 336; if ($t314 < 0 || $t314 + 4 > $__astroPHP_N) __oob($t314);
$l5 = unpack('V', $__astroPHP_M, $t314)[1];
$t315 = ($l5 === 4294967295);
if ($t315) { break 1; }
$t316 = ($l5 === 0);
if ($t316) { break 1; }
$t317 = $l6 + 340; if ($t317 < 0 || $t317 + 4 > $__astroPHP_N) __oob($t317);
C84::f84(unpack('V', $__astroPHP_M, $t317)[1], ($l5 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
do {
$t318 = $l6 + 296; if ($t318 < 0 || $t318 + 4 > $__astroPHP_N) __oob($t318);
$l5 = unpack('V', $__astroPHP_M, $t318)[1];
$t319 = ($l5 === 4294967295);
if ($t319) { break 1; }
$t320 = ($l5 === 0);
if ($t320) { break 1; }
$t321 = $l6 + 300; if ($t321 < 0 || $t321 + 4 > $__astroPHP_N) __oob($t321);
C84::f84(unpack('V', $__astroPHP_M, $t321)[1], ($l5 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$t322 = $l6 + 280; if ($t322 < 0 || $t322 + 4 > $__astroPHP_N) __oob($t322);
$l5 = unpack('V', $__astroPHP_M, $t322)[1];
$t323 = ($l5 === 4294967295);
if ($t323) { break 9; }
$t324 = ($l5 === 0);
if ($t324) { break 9; }
$t325 = $l6 + 284; if ($t325 < 0 || $t325 + 4 > $__astroPHP_N) __oob($t325);
C84::f84(unpack('V', $__astroPHP_M, $t325)[1], ($l5 << (2 & 31)) & 0xFFFFFFFF, 4);
break 9;
} while (false);
C980::f980(($l6 + 312) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF, ($l6 + 56) & 0xFFFFFFFF);
$t326 = $l6 + 312; if ($t326 < 0 || $t326 + 4 > $__astroPHP_N) __oob($t326);
$l5 = unpack('V', $__astroPHP_M, $t326)[1];
$t327 = (((($l6 + 312) & 0xFFFFFFFF) + ((($l5 === 4294967295)) ? 4 : 8)) & 0xFFFFFFFF); $t328 = 0; if ($t327 < 0 || $t327 + 4 > $__astroPHP_N) __oob($t327);
$__astroPHP_M[$t327] = chr($t328 & 255); $__astroPHP_M[$t327 + 1] = chr(($t328 >> 8) & 255); $__astroPHP_M[$t327 + 2] = chr(($t328 >> 16) & 255); $__astroPHP_M[$t327 + 3] = chr(($t328 >> 24) & 255);
do {
$t329 = ($l5 !== 4294967295);
if ($t329) { break 1; }
$t330 = $l6 + 316; if ($t330 < 0 || $t330 + 4 > $__astroPHP_N) __oob($t330);
$t331 = unpack('V', $__astroPHP_M, $t330)[1];
if ($t331) { break 1; }
$t332 = $l6 + 312; $t333 = 4294967295; if ($t332 < 0 || $t332 + 8 > $__astroPHP_N) __oob($t332);
__st64($__astroPHP_M, $t332, $t333);
} while (false);
C984::f984(($l6 + 312) & 0xFFFFFFFF);
$l5 = 1;
break 5;
} while (false);
$t334 = ($l5 === 0);
if ($t334) { break 2; }
$l5 = 2;
break 3;
} while (false);
$t335 = $l5;
if ($t335) { break 1; }
$l5 = 2;
break 2;
} while (false);
$l5 = 0;
} while (false);
$l5 = $l5;
C980::f980(($l6 + 312) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF, ($l6 + 56) & 0xFFFFFFFF);
do {
do {
$t336 = $l6 + 312; if ($t336 < 0 || $t336 + 4 > $__astroPHP_N) __oob($t336);
$t337 = ((unpack('V', $__astroPHP_M, $t336)[1]) === 4294967295);
if ($t337) { break 1; }
$t338 = $l6 + 320; if ($t338 < 0 || $t338 + 4 > $__astroPHP_N) __oob($t338);
$l3 = (int)(((unpack('V', $__astroPHP_M, $t338)[1]) === 0));
break 2;
} while (false);
$t339 = $l6 + 316; if ($t339 < 0 || $t339 + 4 > $__astroPHP_N) __oob($t339);
$l3 = (unpack('V', $__astroPHP_M, $t339)[1]) ^ 1;
} while (false);
$l5 = ($l3) ? 1 : $l5;
} while (false);
$t340 = $l6 + 320; if ($t340 < 0 || $t340 + 4 > $__astroPHP_N) __oob($t340);
$t341 = $l6 + 176; $t342 = unpack('V', $__astroPHP_M, $t340)[1]; if ($t341 < 0 || $t341 + 4 > $__astroPHP_N) __oob($t341);
$__astroPHP_M[$t341] = chr($t342 & 255); $__astroPHP_M[$t341 + 1] = chr(($t342 >> 8) & 255); $__astroPHP_M[$t341 + 2] = chr(($t342 >> 16) & 255); $__astroPHP_M[$t341 + 3] = chr(($t342 >> 24) & 255);
$t343 = $l6 + 312; if ($t343 < 0 || $t343 + 8 > $__astroPHP_N) __oob($t343);
$t344 = $l6 + 168; $t345 = unpack('P', $__astroPHP_M, $t343)[1]; if ($t344 < 0 || $t344 + 8 > $__astroPHP_N) __oob($t344);
__st64($__astroPHP_M, $t344, $t345);
$t346 = $l6 + 180; $t347 = $l5; if ($t346 < 0 || $t346 + 1 > $__astroPHP_N) __oob($t346);
$__astroPHP_M[$t346] = chr($t347 & 255);
do {
do {
$t348 = $l6 + 52; if ($t348 < 0 || $t348 + 1 > $__astroPHP_N) __oob($t348);
$l5 = ord($__astroPHP_M[$t348]);
$t349 = ($l5 === 1);
if ($t349) { break 1; }
do {
do {
do {
do {
$t350 = $l6 + 100; if ($t350 < 0 || $t350 + 1 > $__astroPHP_N) __oob($t350);
$t351 = ord($__astroPHP_M[$t350]);
if ($t351 === 0) { break 1; } elseif ($t351 === 1) { break 5; } elseif ($t351 === 2) { break 2; } else { break 1; }
} while (false);
$t352 = $l5;
if ($t352) { break 2; }
$l5 = 2;
break 3;
} while (false);
$t353 = ($l5 === 0);
if ($t353) { break 1; }
$l5 = 2;
break 2;
} while (false);
$l5 = 0;
} while (false);
$l5 = $l5;
C980::f980(($l6 + 312) & 0xFFFFFFFF, ($l6 + 40) & 0xFFFFFFFF, ($l6 + 88) & 0xFFFFFFFF);
do {
do {
$t354 = $l6 + 312; if ($t354 < 0 || $t354 + 4 > $__astroPHP_N) __oob($t354);
$t355 = ((unpack('V', $__astroPHP_M, $t354)[1]) === 4294967295);
if ($t355) { break 1; }
$t356 = $l6 + 320; if ($t356 < 0 || $t356 + 4 > $__astroPHP_N) __oob($t356);
$l3 = (int)(((unpack('V', $__astroPHP_M, $t356)[1]) === 0));
break 2;
} while (false);
$t357 = $l6 + 316; if ($t357 < 0 || $t357 + 4 > $__astroPHP_N) __oob($t357);
$l3 = (unpack('V', $__astroPHP_M, $t357)[1]) ^ 1;
} while (false);
$l5 = ($l3) ? 1 : $l5;
break 2;
} while (false);
C980::f980(($l6 + 312) & 0xFFFFFFFF, ($l6 + 40) & 0xFFFFFFFF, ($l6 + 88) & 0xFFFFFFFF);
$t358 = $l6 + 312; if ($t358 < 0 || $t358 + 4 > $__astroPHP_N) __oob($t358);
$l5 = unpack('V', $__astroPHP_M, $t358)[1];
$t359 = (((($l6 + 312) & 0xFFFFFFFF) + ((($l5 === 4294967295)) ? 4 : 8)) & 0xFFFFFFFF); $t360 = 0; if ($t359 < 0 || $t359 + 4 > $__astroPHP_N) __oob($t359);
$__astroPHP_M[$t359] = chr($t360 & 255); $__astroPHP_M[$t359 + 1] = chr(($t360 >> 8) & 255); $__astroPHP_M[$t359 + 2] = chr(($t360 >> 16) & 255); $__astroPHP_M[$t359 + 3] = chr(($t360 >> 24) & 255);
do {
$t361 = ($l5 !== 4294967295);
if ($t361) { break 1; }
$t362 = $l6 + 316; if ($t362 < 0 || $t362 + 4 > $__astroPHP_N) __oob($t362);
$t363 = unpack('V', $__astroPHP_M, $t362)[1];
if ($t363) { break 1; }
$t364 = $l6 + 312; $t365 = 4294967295; if ($t364 < 0 || $t364 + 8 > $__astroPHP_N) __oob($t364);
__st64($__astroPHP_M, $t364, $t365);
} while (false);
C984::f984(($l6 + 312) & 0xFFFFFFFF);
$l5 = 1;
} while (false);
$t366 = $l6 + 320; if ($t366 < 0 || $t366 + 4 > $__astroPHP_N) __oob($t366);
$t367 = $l6 + 192; $t368 = unpack('V', $__astroPHP_M, $t366)[1]; if ($t367 < 0 || $t367 + 4 > $__astroPHP_N) __oob($t367);
$__astroPHP_M[$t367] = chr($t368 & 255); $__astroPHP_M[$t367 + 1] = chr(($t368 >> 8) & 255); $__astroPHP_M[$t367 + 2] = chr(($t368 >> 16) & 255); $__astroPHP_M[$t367 + 3] = chr(($t368 >> 24) & 255);
$t369 = $l6 + 312; if ($t369 < 0 || $t369 + 8 > $__astroPHP_N) __oob($t369);
$t370 = $l6 + 184; $t371 = unpack('P', $__astroPHP_M, $t369)[1]; if ($t370 < 0 || $t370 + 8 > $__astroPHP_N) __oob($t370);
__st64($__astroPHP_M, $t370, $t371);
$t372 = $l6 + 196; $t373 = $l5; if ($t372 < 0 || $t372 + 1 > $__astroPHP_N) __oob($t372);
$__astroPHP_M[$t372] = chr($t373 & 255);
$t374 = $l6 + 112; if ($t374 < 0 || $t374 + 8 > $__astroPHP_N) __oob($t374);
$t375 = $l6 + 344; $t376 = unpack('P', $__astroPHP_M, $t374)[1]; if ($t375 < 0 || $t375 + 8 > $__astroPHP_N) __oob($t375);
__st64($__astroPHP_M, $t375, $t376);
$t377 = $l6 + 104; if ($t377 < 0 || $t377 + 8 > $__astroPHP_N) __oob($t377);
$t378 = $l6 + 336; $t379 = unpack('P', $__astroPHP_M, $t377)[1]; if ($t378 < 0 || $t378 + 8 > $__astroPHP_N) __oob($t378);
__st64($__astroPHP_M, $t378, $t379);
$t380 = $l6 + 32; if ($t380 < 0 || $t380 + 8 > $__astroPHP_N) __oob($t380);
$t381 = $l6 + 320; $t382 = unpack('P', $__astroPHP_M, $t380)[1]; if ($t381 < 0 || $t381 + 8 > $__astroPHP_N) __oob($t381);
__st64($__astroPHP_M, $t381, $t382);
$t383 = $l6 + 24; if ($t383 < 0 || $t383 + 8 > $__astroPHP_N) __oob($t383);
$t384 = $l6 + 312; $t385 = unpack('P', $__astroPHP_M, $t383)[1]; if ($t384 < 0 || $t384 + 8 > $__astroPHP_N) __oob($t384);
__st64($__astroPHP_M, $t384, $t385);
C1001::f1001(($l6 + 280) & 0xFFFFFFFF, ($l6 + 336) & 0xFFFFFFFF, ($l6 + 312) & 0xFFFFFFFF);
$t386 = $l6 + 128; if ($t386 < 0 || $t386 + 8 > $__astroPHP_N) __oob($t386);
$t387 = $l6 + 344; $t388 = unpack('P', $__astroPHP_M, $t386)[1]; if ($t387 < 0 || $t387 + 8 > $__astroPHP_N) __oob($t387);
__st64($__astroPHP_M, $t387, $t388);
$t389 = $l6 + 120; if ($t389 < 0 || $t389 + 8 > $__astroPHP_N) __oob($t389);
$t390 = $l6 + 336; $t391 = unpack('P', $__astroPHP_M, $t389)[1]; if ($t390 < 0 || $t390 + 8 > $__astroPHP_N) __oob($t390);
__st64($__astroPHP_M, $t390, $t391);
$t392 = $l6 + 80; if ($t392 < 0 || $t392 + 8 > $__astroPHP_N) __oob($t392);
$t393 = $l6 + 320; $t394 = unpack('P', $__astroPHP_M, $t392)[1]; if ($t393 < 0 || $t393 + 8 > $__astroPHP_N) __oob($t393);
__st64($__astroPHP_M, $t393, $t394);
$t395 = $l6 + 72; if ($t395 < 0 || $t395 + 8 > $__astroPHP_N) __oob($t395);
$t396 = $l6 + 312; $t397 = unpack('P', $__astroPHP_M, $t395)[1]; if ($t396 < 0 || $t396 + 8 > $__astroPHP_N) __oob($t396);
__st64($__astroPHP_M, $t396, $t397);
C1001::f1001(($l6 + 296) & 0xFFFFFFFF, ($l6 + 336) & 0xFFFFFFFF, ($l6 + 312) & 0xFFFFFFFF);
$t398 = $l6 + 288; if ($t398 < 0 || $t398 + 4 > $__astroPHP_N) __oob($t398);
$t399 = $l6 + 272; $t400 = unpack('V', $__astroPHP_M, $t398)[1]; if ($t399 < 0 || $t399 + 4 > $__astroPHP_N) __oob($t399);
$__astroPHP_M[$t399] = chr($t400 & 255); $__astroPHP_M[$t399 + 1] = chr(($t400 >> 8) & 255); $__astroPHP_M[$t399 + 2] = chr(($t400 >> 16) & 255); $__astroPHP_M[$t399 + 3] = chr(($t400 >> 24) & 255);
$t401 = $l6 + 280; if ($t401 < 0 || $t401 + 8 > $__astroPHP_N) __oob($t401);
$t402 = $l6 + 264; $t403 = unpack('P', $__astroPHP_M, $t401)[1]; if ($t402 < 0 || $t402 + 8 > $__astroPHP_N) __oob($t402);
__st64($__astroPHP_M, $t402, $t403);
$t404 = $l6 + 304; if ($t404 < 0 || $t404 + 4 > $__astroPHP_N) __oob($t404);
$t405 = $l6 + 344; $t406 = unpack('V', $__astroPHP_M, $t404)[1]; if ($t405 < 0 || $t405 + 4 > $__astroPHP_N) __oob($t405);
$__astroPHP_M[$t405] = chr($t406 & 255); $__astroPHP_M[$t405 + 1] = chr(($t406 >> 8) & 255); $__astroPHP_M[$t405 + 2] = chr(($t406 >> 16) & 255); $__astroPHP_M[$t405 + 3] = chr(($t406 >> 24) & 255);
$t407 = $l6 + 296; if ($t407 < 0 || $t407 + 8 > $__astroPHP_N) __oob($t407);
$t408 = $l6 + 336; $t409 = unpack('P', $__astroPHP_M, $t407)[1]; if ($t408 < 0 || $t408 + 8 > $__astroPHP_N) __oob($t408);
__st64($__astroPHP_M, $t408, $t409);
do {
do {
$t410 = $l6 + 292; if ($t410 < 0 || $t410 + 1 > $__astroPHP_N) __oob($t410);
$l5 = ord($__astroPHP_M[$t410]);
$t411 = ($l5 === 1);
if ($t411) { break 1; }
do {
do {
do {
do {
$t412 = $l6 + 308; if ($t412 < 0 || $t412 + 1 > $__astroPHP_N) __oob($t412);
$t413 = ord($__astroPHP_M[$t412]);
if ($t413 === 0) { break 1; } elseif ($t413 === 1) { break 5; } elseif ($t413 === 2) { break 2; } else { break 1; }
} while (false);
$t414 = $l5;
if ($t414) { break 2; }
$l5 = 2;
break 3;
} while (false);
$t415 = ($l5 === 0);
if ($t415) { break 1; }
$l5 = 2;
break 2;
} while (false);
$l5 = 0;
} while (false);
$l5 = $l5;
C1002::f1002(($l6 + 312) & 0xFFFFFFFF, ($l6 + 264) & 0xFFFFFFFF, ($l6 + 336) & 0xFFFFFFFF);
do {
do {
$t416 = $l6 + 312; if ($t416 < 0 || $t416 + 4 > $__astroPHP_N) __oob($t416);
$t417 = ((unpack('V', $__astroPHP_M, $t416)[1]) === 4294967295);
if ($t417) { break 1; }
$t418 = $l6 + 320; if ($t418 < 0 || $t418 + 4 > $__astroPHP_N) __oob($t418);
$l3 = (int)(((unpack('V', $__astroPHP_M, $t418)[1]) === 0));
break 2;
} while (false);
$t419 = $l6 + 316; if ($t419 < 0 || $t419 + 4 > $__astroPHP_N) __oob($t419);
$l3 = (unpack('V', $__astroPHP_M, $t419)[1]) ^ 1;
} while (false);
$l5 = ($l3) ? 1 : $l5;
break 2;
} while (false);
C1002::f1002(($l6 + 312) & 0xFFFFFFFF, ($l6 + 264) & 0xFFFFFFFF, ($l6 + 336) & 0xFFFFFFFF);
$t420 = $l6 + 312; if ($t420 < 0 || $t420 + 4 > $__astroPHP_N) __oob($t420);
$l5 = unpack('V', $__astroPHP_M, $t420)[1];
$t421 = (((($l6 + 312) & 0xFFFFFFFF) + ((($l5 === 4294967295)) ? 4 : 8)) & 0xFFFFFFFF); $t422 = 0; if ($t421 < 0 || $t421 + 4 > $__astroPHP_N) __oob($t421);
$__astroPHP_M[$t421] = chr($t422 & 255); $__astroPHP_M[$t421 + 1] = chr(($t422 >> 8) & 255); $__astroPHP_M[$t421 + 2] = chr(($t422 >> 16) & 255); $__astroPHP_M[$t421 + 3] = chr(($t422 >> 24) & 255);
do {
$t423 = ($l5 !== 4294967295);
if ($t423) { break 1; }
$t424 = $l6 + 316; if ($t424 < 0 || $t424 + 4 > $__astroPHP_N) __oob($t424);
$t425 = unpack('V', $__astroPHP_M, $t424)[1];
if ($t425) { break 1; }
$t426 = $l6 + 312; $t427 = 4294967295; if ($t426 < 0 || $t426 + 8 > $__astroPHP_N) __oob($t426);
__st64($__astroPHP_M, $t426, $t427);
} while (false);
C984::f984(($l6 + 312) & 0xFFFFFFFF);
$l5 = 1;
} while (false);
$t428 = $l6 + 320; if ($t428 < 0 || $t428 + 4 > $__astroPHP_N) __oob($t428);
$t429 = $l6 + 208; $t430 = unpack('V', $__astroPHP_M, $t428)[1]; if ($t429 < 0 || $t429 + 4 > $__astroPHP_N) __oob($t429);
$__astroPHP_M[$t429] = chr($t430 & 255); $__astroPHP_M[$t429 + 1] = chr(($t430 >> 8) & 255); $__astroPHP_M[$t429 + 2] = chr(($t430 >> 16) & 255); $__astroPHP_M[$t429 + 3] = chr(($t430 >> 24) & 255);
$t431 = $l6 + 312; if ($t431 < 0 || $t431 + 8 > $__astroPHP_N) __oob($t431);
$t432 = $l6 + 200; $t433 = unpack('P', $__astroPHP_M, $t431)[1]; if ($t432 < 0 || $t432 + 8 > $__astroPHP_N) __oob($t432);
__st64($__astroPHP_M, $t432, $t433);
$t434 = $l6 + 212; $t435 = $l5; if ($t434 < 0 || $t434 + 1 > $__astroPHP_N) __oob($t434);
$__astroPHP_M[$t434] = chr($t435 & 255);
do {
do {
$t436 = $l6 + 148; if ($t436 < 0 || $t436 + 1 > $__astroPHP_N) __oob($t436);
$l5 = ord($__astroPHP_M[$t436]);
$t437 = ($l5 === 1);
if ($t437) { break 1; }
do {
do {
do {
do {
$t438 = $l6 + 164; if ($t438 < 0 || $t438 + 1 > $__astroPHP_N) __oob($t438);
$t439 = ord($__astroPHP_M[$t438]);
if ($t439 === 0) { break 1; } elseif ($t439 === 1) { break 5; } elseif ($t439 === 2) { break 2; } else { break 1; }
} while (false);
$t440 = $l5;
if ($t440) { break 2; }
$l5 = 2;
break 3;
} while (false);
$t441 = ($l5 === 0);
if ($t441) { break 1; }
$l5 = 2;
break 2;
} while (false);
$l5 = 0;
} while (false);
$l5 = $l5;
C980::f980(($l6 + 312) & 0xFFFFFFFF, ($l6 + 136) & 0xFFFFFFFF, ($l6 + 152) & 0xFFFFFFFF);
do {
do {
$t442 = $l6 + 312; if ($t442 < 0 || $t442 + 4 > $__astroPHP_N) __oob($t442);
$t443 = ((unpack('V', $__astroPHP_M, $t442)[1]) === 4294967295);
if ($t443) { break 1; }
$t444 = $l6 + 320; if ($t444 < 0 || $t444 + 4 > $__astroPHP_N) __oob($t444);
$l3 = (int)(((unpack('V', $__astroPHP_M, $t444)[1]) === 0));
break 2;
} while (false);
$t445 = $l6 + 316; if ($t445 < 0 || $t445 + 4 > $__astroPHP_N) __oob($t445);
$l3 = (unpack('V', $__astroPHP_M, $t445)[1]) ^ 1;
} while (false);
$l5 = ($l3) ? 1 : $l5;
break 2;
} while (false);
C980::f980(($l6 + 312) & 0xFFFFFFFF, ($l6 + 136) & 0xFFFFFFFF, ($l6 + 152) & 0xFFFFFFFF);
$t446 = $l6 + 312; if ($t446 < 0 || $t446 + 4 > $__astroPHP_N) __oob($t446);
$l5 = unpack('V', $__astroPHP_M, $t446)[1];
$t447 = (((($l6 + 312) & 0xFFFFFFFF) + ((($l5 === 4294967295)) ? 4 : 8)) & 0xFFFFFFFF); $t448 = 0; if ($t447 < 0 || $t447 + 4 > $__astroPHP_N) __oob($t447);
$__astroPHP_M[$t447] = chr($t448 & 255); $__astroPHP_M[$t447 + 1] = chr(($t448 >> 8) & 255); $__astroPHP_M[$t447 + 2] = chr(($t448 >> 16) & 255); $__astroPHP_M[$t447 + 3] = chr(($t448 >> 24) & 255);
do {
$t449 = ($l5 !== 4294967295);
if ($t449) { break 1; }
$t450 = $l6 + 316; if ($t450 < 0 || $t450 + 4 > $__astroPHP_N) __oob($t450);
$t451 = unpack('V', $__astroPHP_M, $t450)[1];
if ($t451) { break 1; }
$t452 = $l6 + 312; $t453 = 4294967295; if ($t452 < 0 || $t452 + 8 > $__astroPHP_N) __oob($t452);
__st64($__astroPHP_M, $t452, $t453);
} while (false);
C984::f984(($l6 + 312) & 0xFFFFFFFF);
$l5 = 1;
} while (false);
$t454 = $l6 + 320; if ($t454 < 0 || $t454 + 4 > $__astroPHP_N) __oob($t454);
$t455 = $l6 + 224; $t456 = unpack('V', $__astroPHP_M, $t454)[1]; if ($t455 < 0 || $t455 + 4 > $__astroPHP_N) __oob($t455);
$__astroPHP_M[$t455] = chr($t456 & 255); $__astroPHP_M[$t455 + 1] = chr(($t456 >> 8) & 255); $__astroPHP_M[$t455 + 2] = chr(($t456 >> 16) & 255); $__astroPHP_M[$t455 + 3] = chr(($t456 >> 24) & 255);
$t457 = $l6 + 312; if ($t457 < 0 || $t457 + 8 > $__astroPHP_N) __oob($t457);
$t458 = $l6 + 216; $t459 = unpack('P', $__astroPHP_M, $t457)[1]; if ($t458 < 0 || $t458 + 8 > $__astroPHP_N) __oob($t458);
__st64($__astroPHP_M, $t458, $t459);
$t460 = $l6 + 228; $t461 = $l5; if ($t460 < 0 || $t460 + 1 > $__astroPHP_N) __oob($t460);
$__astroPHP_M[$t460] = chr($t461 & 255);
$t462 = $l6 + 144; if ($t462 < 0 || $t462 + 8 > $__astroPHP_N) __oob($t462);
$t463 = $l6 + 344; $t464 = unpack('P', $__astroPHP_M, $t462)[1]; if ($t463 < 0 || $t463 + 8 > $__astroPHP_N) __oob($t463);
__st64($__astroPHP_M, $t463, $t464);
$t465 = $l6 + 136; if ($t465 < 0 || $t465 + 8 > $__astroPHP_N) __oob($t465);
$t466 = $l6 + 336; $t467 = unpack('P', $__astroPHP_M, $t465)[1]; if ($t466 < 0 || $t466 + 8 > $__astroPHP_N) __oob($t466);
__st64($__astroPHP_M, $t466, $t467);
$t468 = $l6 + 48; if ($t468 < 0 || $t468 + 8 > $__astroPHP_N) __oob($t468);
$t469 = $l6 + 320; $t470 = unpack('P', $__astroPHP_M, $t468)[1]; if ($t469 < 0 || $t469 + 8 > $__astroPHP_N) __oob($t469);
__st64($__astroPHP_M, $t469, $t470);
$t471 = $l6 + 40; if ($t471 < 0 || $t471 + 8 > $__astroPHP_N) __oob($t471);
$t472 = $l6 + 312; $t473 = unpack('P', $__astroPHP_M, $t471)[1]; if ($t472 < 0 || $t472 + 8 > $__astroPHP_N) __oob($t472);
__st64($__astroPHP_M, $t472, $t473);
C1001::f1001(($l6 + 296) & 0xFFFFFFFF, ($l6 + 336) & 0xFFFFFFFF, ($l6 + 312) & 0xFFFFFFFF);
$t474 = $l6 + 296; if ($t474 < 0 || $t474 + 8 > $__astroPHP_N) __oob($t474);
$t475 = $l6 + 312; $t476 = unpack('P', $__astroPHP_M, $t474)[1]; if ($t475 < 0 || $t475 + 8 > $__astroPHP_N) __oob($t475);
__st64($__astroPHP_M, $t475, $t476);
$t477 = $l6 + 304; if ($t477 < 0 || $t477 + 4 > $__astroPHP_N) __oob($t477);
$t478 = $l6 + 320; $t479 = unpack('V', $__astroPHP_M, $t477)[1]; if ($t478 < 0 || $t478 + 4 > $__astroPHP_N) __oob($t478);
$__astroPHP_M[$t478] = chr($t479 & 255); $__astroPHP_M[$t478 + 1] = chr(($t479 >> 8) & 255); $__astroPHP_M[$t478 + 2] = chr(($t479 >> 16) & 255); $__astroPHP_M[$t478 + 3] = chr(($t479 >> 24) & 255);
$t480 = $l6 + 308; if ($t480 < 0 || $t480 + 1 > $__astroPHP_N) __oob($t480);
$l3 = ord($__astroPHP_M[$t480]);
C985::f985(($l6 + 312) & 0xFFFFFFFF, 2);
$t481 = $l6 + 312; if ($t481 < 0 || $t481 + 4 > $__astroPHP_N) __oob($t481);
$l5 = unpack('V', $__astroPHP_M, $t481)[1];
do {
do {
$t482 = ($l3 === 1);
if ($t482) { break 1; }
do {
do {
$t483 = ($l5 === 4294967295);
if ($t483) { break 1; }
$t484 = $l6 + 320; if ($t484 < 0 || $t484 + 4 > $__astroPHP_N) __oob($t484);
$l5 = (int)(((unpack('V', $__astroPHP_M, $t484)[1]) === 0));
break 2;
} while (false);
$t485 = $l6 + 316; if ($t485 < 0 || $t485 + 4 > $__astroPHP_N) __oob($t485);
$l5 = (unpack('V', $__astroPHP_M, $t485)[1]) ^ 1;
} while (false);
$l5 = ($l5) ? 1 : $l3;
break 2;
} while (false);
$t486 = (((($l6 + 312) & 0xFFFFFFFF) + ((($l5 === 4294967295)) ? 4 : 8)) & 0xFFFFFFFF); $t487 = 0; if ($t486 < 0 || $t486 + 4 > $__astroPHP_N) __oob($t486);
$__astroPHP_M[$t486] = chr($t487 & 255); $__astroPHP_M[$t486 + 1] = chr(($t487 >> 8) & 255); $__astroPHP_M[$t486 + 2] = chr(($t487 >> 16) & 255); $__astroPHP_M[$t486 + 3] = chr(($t487 >> 24) & 255);
do {
$t488 = ($l5 !== 4294967295);
if ($t488) { break 1; }
$t489 = $l6 + 316; if ($t489 < 0 || $t489 + 4 > $__astroPHP_N) __oob($t489);
$t490 = unpack('V', $__astroPHP_M, $t489)[1];
if ($t490) { break 1; }
$t491 = $l6 + 312; $t492 = 4294967295; if ($t491 < 0 || $t491 + 8 > $__astroPHP_N) __oob($t491);
__st64($__astroPHP_M, $t491, $t492);
} while (false);
C984::f984(($l6 + 312) & 0xFFFFFFFF);
$l5 = 1;
} while (false);
$t493 = $l6 + 320; if ($t493 < 0 || $t493 + 4 > $__astroPHP_N) __oob($t493);
$t494 = $l6 + 344; $t495 = unpack('V', $__astroPHP_M, $t493)[1]; if ($t494 < 0 || $t494 + 4 > $__astroPHP_N) __oob($t494);
$__astroPHP_M[$t494] = chr($t495 & 255); $__astroPHP_M[$t494 + 1] = chr(($t495 >> 8) & 255); $__astroPHP_M[$t494 + 2] = chr(($t495 >> 16) & 255); $__astroPHP_M[$t494 + 3] = chr(($t495 >> 24) & 255);
$t496 = $l6 + 312; if ($t496 < 0 || $t496 + 8 > $__astroPHP_N) __oob($t496);
$t497 = $l6 + 336; $t498 = unpack('P', $__astroPHP_M, $t496)[1]; if ($t497 < 0 || $t497 + 8 > $__astroPHP_N) __oob($t497);
__st64($__astroPHP_M, $t497, $t498);
$t499 = $l6 + 348; $t500 = $l5; if ($t499 < 0 || $t499 + 1 > $__astroPHP_N) __oob($t499);
$__astroPHP_M[$t499] = chr($t500 & 255);
$t501 = $l6 + 16; if ($t501 < 0 || $t501 + 8 > $__astroPHP_N) __oob($t501);
$t502 = $l6 + 320; $t503 = unpack('P', $__astroPHP_M, $t501)[1]; if ($t502 < 0 || $t502 + 8 > $__astroPHP_N) __oob($t502);
__st64($__astroPHP_M, $t502, $t503);
$t504 = $l6 + 8; if ($t504 < 0 || $t504 + 8 > $__astroPHP_N) __oob($t504);
$t505 = $l6 + 312; $t506 = unpack('P', $__astroPHP_M, $t504)[1]; if ($t505 < 0 || $t505 + 8 > $__astroPHP_N) __oob($t505);
__st64($__astroPHP_M, $t505, $t506);
C1003::f1003(($l6 + 280) & 0xFFFFFFFF, ($l6 + 336) & 0xFFFFFFFF, ($l6 + 312) & 0xFFFFFFFF);
$t507 = $l6 + 160; if ($t507 < 0 || $t507 + 8 > $__astroPHP_N) __oob($t507);
$t508 = $l6 + 344; $t509 = unpack('P', $__astroPHP_M, $t507)[1]; if ($t508 < 0 || $t508 + 8 > $__astroPHP_N) __oob($t508);
__st64($__astroPHP_M, $t508, $t509);
$t510 = $l6 + 152; if ($t510 < 0 || $t510 + 8 > $__astroPHP_N) __oob($t510);
$t511 = $l6 + 336; $t512 = unpack('P', $__astroPHP_M, $t510)[1]; if ($t511 < 0 || $t511 + 8 > $__astroPHP_N) __oob($t511);
__st64($__astroPHP_M, $t511, $t512);
$t513 = $l6 + 96; if ($t513 < 0 || $t513 + 8 > $__astroPHP_N) __oob($t513);
$t514 = $l6 + 320; $t515 = unpack('P', $__astroPHP_M, $t513)[1]; if ($t514 < 0 || $t514 + 8 > $__astroPHP_N) __oob($t514);
__st64($__astroPHP_M, $t514, $t515);
$t516 = $l6 + 88; if ($t516 < 0 || $t516 + 8 > $__astroPHP_N) __oob($t516);
$t517 = $l6 + 312; $t518 = unpack('P', $__astroPHP_M, $t516)[1]; if ($t517 < 0 || $t517 + 8 > $__astroPHP_N) __oob($t517);
__st64($__astroPHP_M, $t517, $t518);
C1001::f1001(($l6 + 296) & 0xFFFFFFFF, ($l6 + 336) & 0xFFFFFFFF, ($l6 + 312) & 0xFFFFFFFF);
$t519 = $l6 + 296; if ($t519 < 0 || $t519 + 8 > $__astroPHP_N) __oob($t519);
$t520 = $l6 + 312; $t521 = unpack('P', $__astroPHP_M, $t519)[1]; if ($t520 < 0 || $t520 + 8 > $__astroPHP_N) __oob($t520);
__st64($__astroPHP_M, $t520, $t521);
$t522 = $l6 + 304; if ($t522 < 0 || $t522 + 4 > $__astroPHP_N) __oob($t522);
$t523 = $l6 + 320; $t524 = unpack('V', $__astroPHP_M, $t522)[1]; if ($t523 < 0 || $t523 + 4 > $__astroPHP_N) __oob($t523);
$__astroPHP_M[$t523] = chr($t524 & 255); $__astroPHP_M[$t523 + 1] = chr(($t524 >> 8) & 255); $__astroPHP_M[$t523 + 2] = chr(($t524 >> 16) & 255); $__astroPHP_M[$t523 + 3] = chr(($t524 >> 24) & 255);
$t525 = $l6 + 308; if ($t525 < 0 || $t525 + 1 > $__astroPHP_N) __oob($t525);
$l3 = ord($__astroPHP_M[$t525]);
C985::f985(($l6 + 312) & 0xFFFFFFFF, 2);
$t526 = $l6 + 312; if ($t526 < 0 || $t526 + 4 > $__astroPHP_N) __oob($t526);
$l5 = unpack('V', $__astroPHP_M, $t526)[1];
do {
do {
$t527 = ($l3 === 1);
if ($t527) { break 1; }
do {
do {
$t528 = ($l5 === 4294967295);
if ($t528) { break 1; }
$t529 = $l6 + 320; if ($t529 < 0 || $t529 + 4 > $__astroPHP_N) __oob($t529);
$l5 = (int)(((unpack('V', $__astroPHP_M, $t529)[1]) === 0));
break 2;
} while (false);
$t530 = $l6 + 316; if ($t530 < 0 || $t530 + 4 > $__astroPHP_N) __oob($t530);
$l5 = (unpack('V', $__astroPHP_M, $t530)[1]) ^ 1;
} while (false);
$l5 = ($l5) ? 1 : $l3;
break 2;
} while (false);
$t531 = (((($l6 + 312) & 0xFFFFFFFF) + ((($l5 === 4294967295)) ? 4 : 8)) & 0xFFFFFFFF); $t532 = 0; if ($t531 < 0 || $t531 + 4 > $__astroPHP_N) __oob($t531);
$__astroPHP_M[$t531] = chr($t532 & 255); $__astroPHP_M[$t531 + 1] = chr(($t532 >> 8) & 255); $__astroPHP_M[$t531 + 2] = chr(($t532 >> 16) & 255); $__astroPHP_M[$t531 + 3] = chr(($t532 >> 24) & 255);
do {
$t533 = ($l5 !== 4294967295);
if ($t533) { break 1; }
$t534 = $l6 + 316; if ($t534 < 0 || $t534 + 4 > $__astroPHP_N) __oob($t534);
$t535 = unpack('V', $__astroPHP_M, $t534)[1];
if ($t535) { break 1; }
$t536 = $l6 + 312; $t537 = 4294967295; if ($t536 < 0 || $t536 + 8 > $__astroPHP_N) __oob($t536);
__st64($__astroPHP_M, $t536, $t537);
} while (false);
C984::f984(($l6 + 312) & 0xFFFFFFFF);
$l5 = 1;
} while (false);
$t538 = $l6 + 320; if ($t538 < 0 || $t538 + 4 > $__astroPHP_N) __oob($t538);
$t539 = $l6 + 344; $t540 = unpack('V', $__astroPHP_M, $t538)[1]; if ($t539 < 0 || $t539 + 4 > $__astroPHP_N) __oob($t539);
$__astroPHP_M[$t539] = chr($t540 & 255); $__astroPHP_M[$t539 + 1] = chr(($t540 >> 8) & 255); $__astroPHP_M[$t539 + 2] = chr(($t540 >> 16) & 255); $__astroPHP_M[$t539 + 3] = chr(($t540 >> 24) & 255);
$t541 = $l6 + 312; if ($t541 < 0 || $t541 + 8 > $__astroPHP_N) __oob($t541);
$t542 = $l6 + 336; $t543 = unpack('P', $__astroPHP_M, $t541)[1]; if ($t542 < 0 || $t542 + 8 > $__astroPHP_N) __oob($t542);
__st64($__astroPHP_M, $t542, $t543);
$t544 = $l6 + 348; $t545 = $l5; if ($t544 < 0 || $t544 + 1 > $__astroPHP_N) __oob($t544);
$__astroPHP_M[$t544] = chr($t545 & 255);
$t546 = $l6 + 64; if ($t546 < 0 || $t546 + 8 > $__astroPHP_N) __oob($t546);
$t547 = $l6 + 320; $t548 = unpack('P', $__astroPHP_M, $t546)[1]; if ($t547 < 0 || $t547 + 8 > $__astroPHP_N) __oob($t547);
__st64($__astroPHP_M, $t547, $t548);
$t549 = $l6 + 56; if ($t549 < 0 || $t549 + 8 > $__astroPHP_N) __oob($t549);
$t550 = $l6 + 312; $t551 = unpack('P', $__astroPHP_M, $t549)[1]; if ($t550 < 0 || $t550 + 8 > $__astroPHP_N) __oob($t550);
__st64($__astroPHP_M, $t550, $t551);
C1003::f1003(($l6 + 296) & 0xFFFFFFFF, ($l6 + 336) & 0xFFFFFFFF, ($l6 + 312) & 0xFFFFFFFF);
$t552 = $l6 + 288; if ($t552 < 0 || $t552 + 4 > $__astroPHP_N) __oob($t552);
$t553 = $l6 + 272; $t554 = unpack('V', $__astroPHP_M, $t552)[1]; if ($t553 < 0 || $t553 + 4 > $__astroPHP_N) __oob($t553);
$__astroPHP_M[$t553] = chr($t554 & 255); $__astroPHP_M[$t553 + 1] = chr(($t554 >> 8) & 255); $__astroPHP_M[$t553 + 2] = chr(($t554 >> 16) & 255); $__astroPHP_M[$t553 + 3] = chr(($t554 >> 24) & 255);
$t555 = $l6 + 280; if ($t555 < 0 || $t555 + 8 > $__astroPHP_N) __oob($t555);
$t556 = $l6 + 264; $t557 = unpack('P', $__astroPHP_M, $t555)[1]; if ($t556 < 0 || $t556 + 8 > $__astroPHP_N) __oob($t556);
__st64($__astroPHP_M, $t556, $t557);
$t558 = $l6 + 304; if ($t558 < 0 || $t558 + 4 > $__astroPHP_N) __oob($t558);
$t559 = $l6 + 344; $t560 = unpack('V', $__astroPHP_M, $t558)[1]; if ($t559 < 0 || $t559 + 4 > $__astroPHP_N) __oob($t559);
$__astroPHP_M[$t559] = chr($t560 & 255); $__astroPHP_M[$t559 + 1] = chr(($t560 >> 8) & 255); $__astroPHP_M[$t559 + 2] = chr(($t560 >> 16) & 255); $__astroPHP_M[$t559 + 3] = chr(($t560 >> 24) & 255);
$t561 = $l6 + 296; if ($t561 < 0 || $t561 + 8 > $__astroPHP_N) __oob($t561);
$t562 = $l6 + 336; $t563 = unpack('P', $__astroPHP_M, $t561)[1]; if ($t562 < 0 || $t562 + 8 > $__astroPHP_N) __oob($t562);
__st64($__astroPHP_M, $t562, $t563);
do {
do {
$t564 = $l6 + 292; if ($t564 < 0 || $t564 + 1 > $__astroPHP_N) __oob($t564);
$l5 = ord($__astroPHP_M[$t564]);
$t565 = ($l5 === 1);
if ($t565) { break 1; }
do {
do {
do {
do {
$t566 = $l6 + 308; if ($t566 < 0 || $t566 + 1 > $__astroPHP_N) __oob($t566);
$t567 = ord($__astroPHP_M[$t566]);
if ($t567 === 0) { break 1; } elseif ($t567 === 1) { break 5; } elseif ($t567 === 2) { break 2; } else { break 1; }
} while (false);
$t568 = $l5;
if ($t568) { break 2; }
$l5 = 2;
break 3;
} while (false);
$t569 = ($l5 === 0);
if ($t569) { break 1; }
$l5 = 2;
break 2;
} while (false);
$l5 = 0;
} while (false);
$l5 = $l5;
C1002::f1002(($l6 + 312) & 0xFFFFFFFF, ($l6 + 264) & 0xFFFFFFFF, ($l6 + 336) & 0xFFFFFFFF);
do {
do {
$t570 = $l6 + 312; if ($t570 < 0 || $t570 + 4 > $__astroPHP_N) __oob($t570);
$t571 = ((unpack('V', $__astroPHP_M, $t570)[1]) === 4294967295);
if ($t571) { break 1; }
$t572 = $l6 + 320; if ($t572 < 0 || $t572 + 4 > $__astroPHP_N) __oob($t572);
$l3 = (int)(((unpack('V', $__astroPHP_M, $t572)[1]) === 0));
break 2;
} while (false);
$t573 = $l6 + 316; if ($t573 < 0 || $t573 + 4 > $__astroPHP_N) __oob($t573);
$l3 = (unpack('V', $__astroPHP_M, $t573)[1]) ^ 1;
} while (false);
$l5 = ($l3) ? 1 : $l5;
break 2;
} while (false);
C1002::f1002(($l6 + 312) & 0xFFFFFFFF, ($l6 + 264) & 0xFFFFFFFF, ($l6 + 336) & 0xFFFFFFFF);
$t574 = $l6 + 312; if ($t574 < 0 || $t574 + 4 > $__astroPHP_N) __oob($t574);
$l5 = unpack('V', $__astroPHP_M, $t574)[1];
$t575 = (((($l6 + 312) & 0xFFFFFFFF) + ((($l5 === 4294967295)) ? 4 : 8)) & 0xFFFFFFFF); $t576 = 0; if ($t575 < 0 || $t575 + 4 > $__astroPHP_N) __oob($t575);
$__astroPHP_M[$t575] = chr($t576 & 255); $__astroPHP_M[$t575 + 1] = chr(($t576 >> 8) & 255); $__astroPHP_M[$t575 + 2] = chr(($t576 >> 16) & 255); $__astroPHP_M[$t575 + 3] = chr(($t576 >> 24) & 255);
do {
$t577 = ($l5 !== 4294967295);
if ($t577) { break 1; }
$t578 = $l6 + 316; if ($t578 < 0 || $t578 + 4 > $__astroPHP_N) __oob($t578);
$t579 = unpack('V', $__astroPHP_M, $t578)[1];
if ($t579) { break 1; }
$t580 = $l6 + 312; $t581 = 4294967295; if ($t580 < 0 || $t580 + 8 > $__astroPHP_N) __oob($t580);
__st64($__astroPHP_M, $t580, $t581);
} while (false);
C984::f984(($l6 + 312) & 0xFFFFFFFF);
$l5 = 1;
} while (false);
$t582 = $l6 + 320; if ($t582 < 0 || $t582 + 4 > $__astroPHP_N) __oob($t582);
$t583 = $l6 + 240; $t584 = unpack('V', $__astroPHP_M, $t582)[1]; if ($t583 < 0 || $t583 + 4 > $__astroPHP_N) __oob($t583);
$__astroPHP_M[$t583] = chr($t584 & 255); $__astroPHP_M[$t583 + 1] = chr(($t584 >> 8) & 255); $__astroPHP_M[$t583 + 2] = chr(($t584 >> 16) & 255); $__astroPHP_M[$t583 + 3] = chr(($t584 >> 24) & 255);
$t585 = $l6 + 312; if ($t585 < 0 || $t585 + 8 > $__astroPHP_N) __oob($t585);
$t586 = $l6 + 232; $t587 = unpack('P', $__astroPHP_M, $t585)[1]; if ($t586 < 0 || $t586 + 8 > $__astroPHP_N) __oob($t586);
__st64($__astroPHP_M, $t586, $t587);
$t588 = $l6 + 244; $t589 = $l5; if ($t588 < 0 || $t588 + 1 > $__astroPHP_N) __oob($t588);
$__astroPHP_M[$t588] = chr($t589 & 255);
C1004::f1004(($l6 + 312) & 0xFFFFFFFF, ($l6 + 232) & 0xFFFFFFFF, ($l6 + 200) & 0xFFFFFFFF);
$t590 = $l6 + 312; if ($t590 < 0 || $t590 + 8 > $__astroPHP_N) __oob($t590);
$l30 = unpack('P', $__astroPHP_M, $t590)[1];
$t591 = $l6 + 336; $t592 = $l30; if ($t591 < 0 || $t591 + 8 > $__astroPHP_N) __oob($t591);
__st64($__astroPHP_M, $t591, $t592);
$t593 = $l6 + 320; if ($t593 < 0 || $t593 + 4 > $__astroPHP_N) __oob($t593);
$t594 = $l6 + 344; $t595 = unpack('V', $__astroPHP_M, $t593)[1]; if ($t594 < 0 || $t594 + 4 > $__astroPHP_N) __oob($t594);
$__astroPHP_M[$t594] = chr($t595 & 255); $__astroPHP_M[$t594 + 1] = chr(($t595 >> 8) & 255); $__astroPHP_M[$t594 + 2] = chr(($t595 >> 16) & 255); $__astroPHP_M[$t594 + 3] = chr(($t595 >> 24) & 255);
do {
do {
$t596 = ((($l30 & 0xFFFFFFFF)) === 4294967295);
if ($t596) { break 1; }
$t597 = $l6 + 344; if ($t597 < 0 || $t597 + 4 > $__astroPHP_N) __oob($t597);
$l5 = ((unpack('V', $__astroPHP_M, $t597)[1]) << (2 & 31)) & 0xFFFFFFFF;
$t598 = $l6 + 340; if ($t598 < 0 || $t598 + 4 > $__astroPHP_N) __oob($t598);
$l3 = unpack('V', $__astroPHP_M, $t598)[1];
break 2;
} while (false);
do {
$t599 = $l6 + 340; if ($t599 < 0 || $t599 + 4 > $__astroPHP_N) __oob($t599);
$t600 = ((unpack('V', $__astroPHP_M, $t599)[1]) === 1);
if ($t600) { break 1; }
$l5 = 0;
$l3 = 4;
break 2;
} while (false);
$l5 = 4;
$l3 = ($l6 + 344) & 0xFFFFFFFF;
} while (false);
$l3 = $l3;
$t601 = $l6 + 324; if ($t601 < 0 || $t601 + 1 > $__astroPHP_N) __oob($t601);
$l10 = ord($__astroPHP_M[$t601]);
do {
$l5 = $l5;
$t602 = ($l5 === 0);
if ($t602) { break 1; }
$l9 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l5 = $l5;
$l3 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
$l2 = ($l9 + $l5) & 0xFFFFFFFF;
$t603 = $l2; if ($t603 < 0 || $t603 + 4 > $__astroPHP_N) __oob($t603);
$t604 = $l2;
$l2 = unpack('V', $__astroPHP_M, $t603)[1];
$l4 = $l2 >> (16 & 31);
$l3 = __divu(($l4 | (($l3 << (16 & 31)) & 0xFFFFFFFF)), 3);
$l2 = (((($l4 - (__mul32($l3, 3))) & 0xFFFFFFFF) << (16 & 31)) & 0xFFFFFFFF) | ($l2 & 65535);
$l4 = __divu($l2, 3);
$t605 = $t604; $t606 = $l4 | (($l3 << (16 & 31)) & 0xFFFFFFFF); if ($t605 < 0 || $t605 + 4 > $__astroPHP_N) __oob($t605);
$__astroPHP_M[$t605] = chr($t606 & 255); $__astroPHP_M[$t605 + 1] = chr(($t606 >> 8) & 255); $__astroPHP_M[$t605 + 2] = chr(($t606 >> 16) & 255); $__astroPHP_M[$t605 + 3] = chr(($t606 >> 24) & 255);
$l0 = ($l5 + 4294967292) & 0xFFFFFFFF;
$l5 = $l0;
$l3 = ($l2 - (__mul32($l4, 3))) & 0xFFFFFFFF;
$t607 = $l0;
if ($t607) { continue 1; }
break;
}
} while (false);
C984::f984(($l6 + 336) & 0xFFFFFFFF);
$t608 = $l6 + 336; if ($t608 < 0 || $t608 + 4 > $__astroPHP_N) __oob($t608);
$l5 = unpack('V', $__astroPHP_M, $t608)[1];
do {
do {
$t609 = (($l10 & 255) === 1);
if ($t609) { break 1; }
do {
do {
$t610 = ($l5 === 4294967295);
if ($t610) { break 1; }
$t611 = $l6 + 344; if ($t611 < 0 || $t611 + 4 > $__astroPHP_N) __oob($t611);
$l5 = (int)(((unpack('V', $__astroPHP_M, $t611)[1]) === 0));
break 2;
} while (false);
$t612 = $l6 + 340; if ($t612 < 0 || $t612 + 4 > $__astroPHP_N) __oob($t612);
$l5 = (unpack('V', $__astroPHP_M, $t612)[1]) ^ 1;
} while (false);
$l5 = ($l5) ? 1 : $l10;
break 2;
} while (false);
$t613 = (((($l6 + 336) & 0xFFFFFFFF) + ((($l5 === 4294967295)) ? 4 : 8)) & 0xFFFFFFFF); $t614 = 0; if ($t613 < 0 || $t613 + 4 > $__astroPHP_N) __oob($t613);
$__astroPHP_M[$t613] = chr($t614 & 255); $__astroPHP_M[$t613 + 1] = chr(($t614 >> 8) & 255); $__astroPHP_M[$t613 + 2] = chr(($t614 >> 16) & 255); $__astroPHP_M[$t613 + 3] = chr(($t614 >> 24) & 255);
do {
$t615 = ($l5 !== 4294967295);
if ($t615) { break 1; }
$t616 = $l6 + 340; if ($t616 < 0 || $t616 + 4 > $__astroPHP_N) __oob($t616);
$t617 = unpack('V', $__astroPHP_M, $t616)[1];
if ($t617) { break 1; }
$t618 = $l6 + 336; $t619 = 4294967295; if ($t618 < 0 || $t618 + 8 > $__astroPHP_N) __oob($t618);
__st64($__astroPHP_M, $t618, $t619);
} while (false);
C984::f984(($l6 + 336) & 0xFFFFFFFF);
$l5 = 1;
} while (false);
$t620 = $l6 + 344; if ($t620 < 0 || $t620 + 4 > $__astroPHP_N) __oob($t620);
$t621 = $l6 + 256; $t622 = unpack('V', $__astroPHP_M, $t620)[1]; if ($t621 < 0 || $t621 + 4 > $__astroPHP_N) __oob($t621);
$__astroPHP_M[$t621] = chr($t622 & 255); $__astroPHP_M[$t621 + 1] = chr(($t622 >> 8) & 255); $__astroPHP_M[$t621 + 2] = chr(($t622 >> 16) & 255); $__astroPHP_M[$t621 + 3] = chr(($t622 >> 24) & 255);
$t623 = $l6 + 336; if ($t623 < 0 || $t623 + 8 > $__astroPHP_N) __oob($t623);
$t624 = $l6 + 248; $t625 = unpack('P', $__astroPHP_M, $t623)[1]; if ($t624 < 0 || $t624 + 8 > $__astroPHP_N) __oob($t624);
__st64($__astroPHP_M, $t624, $t625);
$t626 = $l6 + 260; $t627 = $l5; if ($t626 < 0 || $t626 + 1 > $__astroPHP_N) __oob($t626);
$__astroPHP_M[$t626] = chr($t627 & 255);
$t628 = $l6 + 208; if ($t628 < 0 || $t628 + 8 > $__astroPHP_N) __oob($t628);
$t629 = $l6 + 320; $t630 = unpack('P', $__astroPHP_M, $t628)[1]; if ($t629 < 0 || $t629 + 8 > $__astroPHP_N) __oob($t629);
__st64($__astroPHP_M, $t629, $t630);
$t631 = $l6 + 200; if ($t631 < 0 || $t631 + 8 > $__astroPHP_N) __oob($t631);
$t632 = $l6 + 312; $t633 = unpack('P', $__astroPHP_M, $t631)[1]; if ($t632 < 0 || $t632 + 8 > $__astroPHP_N) __oob($t632);
__st64($__astroPHP_M, $t632, $t633);
C1004::f1004(($l6 + 336) & 0xFFFFFFFF, ($l6 + 312) & 0xFFFFFFFF, ($l6 + 216) & 0xFFFFFFFF);
C1005::f1005(($l6 + 264) & 0xFFFFFFFF, ($l6 + 336) & 0xFFFFFFFF);
$t634 = $l6 + 224; if ($t634 < 0 || $t634 + 8 > $__astroPHP_N) __oob($t634);
$t635 = $l6 + 320; $t636 = unpack('P', $__astroPHP_M, $t634)[1]; if ($t635 < 0 || $t635 + 8 > $__astroPHP_N) __oob($t635);
__st64($__astroPHP_M, $t635, $t636);
$t637 = $l6 + 216; if ($t637 < 0 || $t637 + 8 > $__astroPHP_N) __oob($t637);
$t638 = $l6 + 312; $t639 = unpack('P', $__astroPHP_M, $t637)[1]; if ($t638 < 0 || $t638 + 8 > $__astroPHP_N) __oob($t638);
__st64($__astroPHP_M, $t638, $t639);
C1004::f1004(($l6 + 280) & 0xFFFFFFFF, ($l6 + 312) & 0xFFFFFFFF, ($l6 + 168) & 0xFFFFFFFF);
$t640 = $l6 + 256; if ($t640 < 0 || $t640 + 8 > $__astroPHP_N) __oob($t640);
$t641 = $l6 + 320; $t642 = unpack('P', $__astroPHP_M, $t640)[1]; if ($t641 < 0 || $t641 + 8 > $__astroPHP_N) __oob($t641);
__st64($__astroPHP_M, $t641, $t642);
$t643 = $l6 + 248; if ($t643 < 0 || $t643 + 8 > $__astroPHP_N) __oob($t643);
$t644 = $l6 + 312; $t645 = unpack('P', $__astroPHP_M, $t643)[1]; if ($t644 < 0 || $t644 + 8 > $__astroPHP_N) __oob($t644);
__st64($__astroPHP_M, $t644, $t645);
C1006::f1006(($l6 + 336) & 0xFFFFFFFF, ($l6 + 280) & 0xFFFFFFFF, ($l6 + 312) & 0xFFFFFFFF);
C1005::f1005(($l6 + 296) & 0xFFFFFFFF, ($l6 + 336) & 0xFFFFFFFF);
$t646 = $l6 + 196; if ($t646 < 0 || $t646 + 1 > $__astroPHP_N) __oob($t646);
$l3 = ord($__astroPHP_M[$t646]);
$t647 = $l6 + 312; $t648 = 4294967294; if ($t647 < 0 || $t647 + 4 > $__astroPHP_N) __oob($t647);
$__astroPHP_M[$t647] = chr($t648 & 255); $__astroPHP_M[$t647 + 1] = chr(($t648 >> 8) & 255); $__astroPHP_M[$t647 + 2] = chr(($t648 >> 16) & 255); $__astroPHP_M[$t647 + 3] = chr(($t648 >> 24) & 255);
$t649 = $l6 + 184; if ($t649 < 0 || $t649 + 4 > $__astroPHP_N) __oob($t649);
$l5 = unpack('V', $__astroPHP_M, $t649)[1];
$t650 = $l6 + 316; $t651 = ($l6 + 184) & 0xFFFFFFFF; if ($t650 < 0 || $t650 + 4 > $__astroPHP_N) __oob($t650);
$__astroPHP_M[$t650] = chr($t651 & 255); $__astroPHP_M[$t650 + 1] = chr(($t651 >> 8) & 255); $__astroPHP_M[$t650 + 2] = chr(($t651 >> 16) & 255); $__astroPHP_M[$t650 + 3] = chr(($t651 >> 24) & 255);
do {
do {
$t652 = ($l5 === 4294967295);
if ($t652) { break 1; }
$t653 = $l6 + 192; if ($t653 < 0 || $t653 + 4 > $__astroPHP_N) __oob($t653);
$l2 = (int)(((unpack('V', $__astroPHP_M, $t653)[1]) === 0));
break 2;
} while (false);
$t654 = $l6 + 188; if ($t654 < 0 || $t654 + 4 > $__astroPHP_N) __oob($t654);
$l2 = (unpack('V', $__astroPHP_M, $t654)[1]) ^ 1;
} while (false);
do {
do {
$t655 = $l2;
if ($t655) { break 1; }
C982::f982(($l6 + 336) & 0xFFFFFFFF, ($l6 + 312) & 0xFFFFFFFF, 0, 1);
break 2;
} while (false);
$t656 = $l6 + 192; if ($t656 < 0 || $t656 + 4 > $__astroPHP_N) __oob($t656);
$l2 = unpack('V', $__astroPHP_M, $t656)[1];
do {
do {
do {
do {
do {
do {
$t657 = ($l5 === 4294967295);
if ($t657) { break 1; }
$t658 = $l6 + 188; if ($t658 < 0 || $t658 + 4 > $__astroPHP_N) __oob($t658);
$l9 = unpack('V', $__astroPHP_M, $t658)[1];
$l4 = $l2;
$l0 = 4294967295;
do {
do {
$t659 = $l2;
if ($t659 === 0) { break 8; } elseif ($t659 === 1) { break 1; } else { break 2; }
} while (false);
$t660 = $l9; if ($t660 < 0 || $t660 + 4 > $__astroPHP_N) __oob($t660);
$l5 = unpack('V', $__astroPHP_M, $t660)[1];
$l4 = 1;
break 3;
} while (false);
do {
do {
do {
$t661 = $l2;
if ($t661) { break 1; }
$l4 = 4;
$l0 = 0;
break 2;
} while (false);
C87::f87();
do {
$l4 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
$t662 = C83::f83($l4, 4);
$l5 = $t662;
$t663 = $l5;
if ($t663) { break 1; }
$l4 = $l4;
$l0 = 4;
$l5 = 1;
break 3;
} while (false);
$l4 = $l5;
$l0 = $l2;
} while (false);
$l5 = 0;
} while (false);
$l0 = $l0;
$l4 = $l4;
$t664 = $l5;
if ($t664) { break 3; }
do {
$t665 = $l2;
if ($t665) { break 1; }
$l5 = 0;
break 6;
} while (false);
$l5 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
$t666 = ($l5 === 0);
if ($t666) { break 4; }
__copy($__astroPHP_M, $l4, $l9, $l5);
break 4;
} while (false);
$l5 = $l2;
$t667 = $l6 + 188; if ($t667 < 0 || $t667 + 4 > $__astroPHP_N) __oob($t667);
$l4 = unpack('V', $__astroPHP_M, $t667)[1];
} while (false);
$l0 = 4294967295;
break 4;
} while (false);
C1851::f1851($l0, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = $l2;
} while (false);
$l4 = $l4;
$l0 = $l0;
} while (false);
$t668 = $l6 + 344; $t669 = $l5; if ($t668 < 0 || $t668 + 4 > $__astroPHP_N) __oob($t668);
$__astroPHP_M[$t668] = chr($t669 & 255); $__astroPHP_M[$t668 + 1] = chr(($t669 >> 8) & 255); $__astroPHP_M[$t668 + 2] = chr(($t669 >> 16) & 255); $__astroPHP_M[$t668 + 3] = chr(($t669 >> 24) & 255);
$t670 = $l6 + 340; $t671 = $l4; if ($t670 < 0 || $t670 + 4 > $__astroPHP_N) __oob($t670);
$__astroPHP_M[$t670] = chr($t671 & 255); $__astroPHP_M[$t670 + 1] = chr(($t671 >> 8) & 255); $__astroPHP_M[$t670 + 2] = chr(($t671 >> 16) & 255); $__astroPHP_M[$t670 + 3] = chr(($t671 >> 24) & 255);
$t672 = $l6 + 336; $t673 = $l0; if ($t672 < 0 || $t672 + 4 > $__astroPHP_N) __oob($t672);
$__astroPHP_M[$t672] = chr($t673 & 255); $__astroPHP_M[$t672 + 1] = chr(($t673 >> 8) & 255); $__astroPHP_M[$t672 + 2] = chr(($t673 >> 16) & 255); $__astroPHP_M[$t672 + 3] = chr(($t673 >> 24) & 255);
} while (false);
$t674 = $l6 + 336; if ($t674 < 0 || $t674 + 4 > $__astroPHP_N) __oob($t674);
$l5 = unpack('V', $__astroPHP_M, $t674)[1];
do {
do {
$t675 = (($l3 & 255) === 1);
if ($t675) { break 1; }
do {
do {
$t676 = ($l5 === 4294967295);
if ($t676) { break 1; }
$t677 = $l6 + 344; if ($t677 < 0 || $t677 + 4 > $__astroPHP_N) __oob($t677);
$l5 = (int)(((unpack('V', $__astroPHP_M, $t677)[1]) === 0));
break 2;
} while (false);
$t678 = $l6 + 340; if ($t678 < 0 || $t678 + 4 > $__astroPHP_N) __oob($t678);
$l5 = (unpack('V', $__astroPHP_M, $t678)[1]) ^ 1;
} while (false);
$l5 = ($l5) ? 1 : $l3;
break 2;
} while (false);
$t679 = (((($l6 + 336) & 0xFFFFFFFF) + ((($l5 === 4294967295)) ? 4 : 8)) & 0xFFFFFFFF); $t680 = 0; if ($t679 < 0 || $t679 + 4 > $__astroPHP_N) __oob($t679);
$__astroPHP_M[$t679] = chr($t680 & 255); $__astroPHP_M[$t679 + 1] = chr(($t680 >> 8) & 255); $__astroPHP_M[$t679 + 2] = chr(($t680 >> 16) & 255); $__astroPHP_M[$t679 + 3] = chr(($t680 >> 24) & 255);
do {
$t681 = ($l5 !== 4294967295);
if ($t681) { break 1; }
$t682 = $l6 + 340; if ($t682 < 0 || $t682 + 4 > $__astroPHP_N) __oob($t682);
$t683 = unpack('V', $__astroPHP_M, $t682)[1];
if ($t683) { break 1; }
$t684 = $l6 + 336; $t685 = 4294967295; if ($t684 < 0 || $t684 + 8 > $__astroPHP_N) __oob($t684);
__st64($__astroPHP_M, $t684, $t685);
} while (false);
C984::f984(($l6 + 336) & 0xFFFFFFFF);
$l5 = 1;
} while (false);
$t686 = $l6 + 344; if ($t686 < 0 || $t686 + 4 > $__astroPHP_N) __oob($t686);
$t687 = $l6 + 320; $t688 = unpack('V', $__astroPHP_M, $t686)[1]; if ($t687 < 0 || $t687 + 4 > $__astroPHP_N) __oob($t687);
$__astroPHP_M[$t687] = chr($t688 & 255); $__astroPHP_M[$t687 + 1] = chr(($t688 >> 8) & 255); $__astroPHP_M[$t687 + 2] = chr(($t688 >> 16) & 255); $__astroPHP_M[$t687 + 3] = chr(($t688 >> 24) & 255);
$t689 = $l6 + 336; if ($t689 < 0 || $t689 + 8 > $__astroPHP_N) __oob($t689);
$t690 = $l6 + 312; $t691 = unpack('P', $__astroPHP_M, $t689)[1]; if ($t690 < 0 || $t690 + 8 > $__astroPHP_N) __oob($t690);
__st64($__astroPHP_M, $t690, $t691);
$t692 = $l6 + 324; $t693 = $l5; if ($t692 < 0 || $t692 + 1 > $__astroPHP_N) __oob($t692);
$__astroPHP_M[$t692] = chr($t693 & 255);
C1001::f1001(($l6 + 336) & 0xFFFFFFFF, ($l6 + 296) & 0xFFFFFFFF, ($l6 + 312) & 0xFFFFFFFF);
$t694 = $l6 + 336; if ($t694 < 0 || $t694 + 8 > $__astroPHP_N) __oob($t694);
$t695 = $l6 + 248; $t696 = unpack('P', $__astroPHP_M, $t694)[1]; if ($t695 < 0 || $t695 + 8 > $__astroPHP_N) __oob($t695);
__st64($__astroPHP_M, $t695, $t696);
$t697 = $l6 + 344; if ($t697 < 0 || $t697 + 8 > $__astroPHP_N) __oob($t697);
$t698 = $l6 + 256; $t699 = unpack('P', $__astroPHP_M, $t697)[1]; if ($t698 < 0 || $t698 + 8 > $__astroPHP_N) __oob($t698);
__st64($__astroPHP_M, $t698, $t699);
C999::f999(($l6 + 296) & 0xFFFFFFFF, ($l6 + 264) & 0xFFFFFFFF, ($l6 + 184) & 0xFFFFFFFF);
$t700 = $l6 + 280; if ($t700 < 0 || $t700 + 8 > $__astroPHP_N) __oob($t700);
$l30 = unpack('P', $__astroPHP_M, $t700)[1];
$t701 = 0 + 1105496; if ($t701 < 0 || $t701 + 8 > $__astroPHP_N) __oob($t701);
$t702 = $l6 + 280; $t703 = unpack('P', $__astroPHP_M, $t701)[1]; if ($t702 < 0 || $t702 + 8 > $__astroPHP_N) __oob($t702);
__st64($__astroPHP_M, $t702, $t703);
$t704 = $l6 + 288; if ($t704 < 0 || $t704 + 8 > $__astroPHP_N) __oob($t704);
$l32 = unpack('P', $__astroPHP_M, $t704)[1];
$t705 = 0 + 1105504; if ($t705 < 0 || $t705 + 8 > $__astroPHP_N) __oob($t705);
$t706 = $l6 + 288; $t707 = unpack('P', $__astroPHP_M, $t705)[1]; if ($t706 < 0 || $t706 + 8 > $__astroPHP_N) __oob($t706);
__st64($__astroPHP_M, $t706, $t707);
$t708 = $l6 + 344; $t709 = $l32; if ($t708 < 0 || $t708 + 8 > $__astroPHP_N) __oob($t708);
__st64($__astroPHP_M, $t708, $t709);
$t710 = $l6 + 336; $t711 = $l30; if ($t710 < 0 || $t710 + 8 > $__astroPHP_N) __oob($t710);
__st64($__astroPHP_M, $t710, $t711);
C1007::f1007(($l6 + 312) & 0xFFFFFFFF, ($l6 + 336) & 0xFFFFFFFF, ($l6 + 296) & 0xFFFFFFFF);
do {
$t712 = $l6 + 280; if ($t712 < 0 || $t712 + 4 > $__astroPHP_N) __oob($t712);
$l5 = unpack('V', $__astroPHP_M, $t712)[1];
$t713 = ($l5 === 4294967295);
if ($t713) { break 1; }
$t714 = ($l5 === 0);
if ($t714) { break 1; }
$t715 = $l6 + 284; if ($t715 < 0 || $t715 + 4 > $__astroPHP_N) __oob($t715);
C84::f84(unpack('V', $__astroPHP_M, $t715)[1], ($l5 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$t716 = $l6 + 320; if ($t716 < 0 || $t716 + 8 > $__astroPHP_N) __oob($t716);
$t717 = $l6 + 288; $t718 = unpack('P', $__astroPHP_M, $t716)[1]; if ($t717 < 0 || $t717 + 8 > $__astroPHP_N) __oob($t717);
__st64($__astroPHP_M, $t717, $t718);
$t719 = $l6 + 312; if ($t719 < 0 || $t719 + 8 > $__astroPHP_N) __oob($t719);
$t720 = $l6 + 280; $t721 = unpack('P', $__astroPHP_M, $t719)[1]; if ($t720 < 0 || $t720 + 8 > $__astroPHP_N) __oob($t720);
__st64($__astroPHP_M, $t720, $t721);
do {
$t722 = $l6 + 296; if ($t722 < 0 || $t722 + 4 > $__astroPHP_N) __oob($t722);
$l5 = unpack('V', $__astroPHP_M, $t722)[1];
$t723 = ($l5 === 4294967295);
if ($t723) { break 1; }
$t724 = ($l5 === 0);
if ($t724) { break 1; }
$t725 = $l6 + 300; if ($t725 < 0 || $t725 + 4 > $__astroPHP_N) __oob($t725);
C84::f84(unpack('V', $__astroPHP_M, $t725)[1], ($l5 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$t726 = $l6 + 264; if ($t726 < 0 || $t726 + 8 > $__astroPHP_N) __oob($t726);
$l30 = unpack('P', $__astroPHP_M, $t726)[1];
$t727 = 0 + 1105496; if ($t727 < 0 || $t727 + 8 > $__astroPHP_N) __oob($t727);
$t728 = $l6 + 264; $t729 = unpack('P', $__astroPHP_M, $t727)[1]; if ($t728 < 0 || $t728 + 8 > $__astroPHP_N) __oob($t728);
__st64($__astroPHP_M, $t728, $t729);
$t730 = $l6 + 272; if ($t730 < 0 || $t730 + 8 > $__astroPHP_N) __oob($t730);
$l32 = unpack('P', $__astroPHP_M, $t730)[1];
$t731 = 0 + 1105504; if ($t731 < 0 || $t731 + 8 > $__astroPHP_N) __oob($t731);
$t732 = $l6 + 272; $t733 = unpack('P', $__astroPHP_M, $t731)[1]; if ($t732 < 0 || $t732 + 8 > $__astroPHP_N) __oob($t732);
__st64($__astroPHP_M, $t732, $t733);
$t734 = $l6 + 344; $t735 = $l32; if ($t734 < 0 || $t734 + 8 > $__astroPHP_N) __oob($t734);
__st64($__astroPHP_M, $t734, $t735);
$t736 = $l6 + 336; $t737 = $l30; if ($t736 < 0 || $t736 + 8 > $__astroPHP_N) __oob($t736);
__st64($__astroPHP_M, $t736, $t737);
C1004::f1004(($l6 + 312) & 0xFFFFFFFF, ($l6 + 336) & 0xFFFFFFFF, ($l6 + 248) & 0xFFFFFFFF);
do {
$t738 = $l6 + 264; if ($t738 < 0 || $t738 + 4 > $__astroPHP_N) __oob($t738);
$l5 = unpack('V', $__astroPHP_M, $t738)[1];
$t739 = ($l5 === 4294967295);
if ($t739) { break 1; }
$t740 = ($l5 === 0);
if ($t740) { break 1; }
$t741 = $l6 + 268; if ($t741 < 0 || $t741 + 4 > $__astroPHP_N) __oob($t741);
C84::f84(unpack('V', $__astroPHP_M, $t741)[1], ($l5 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$t742 = $l6 + 320; if ($t742 < 0 || $t742 + 8 > $__astroPHP_N) __oob($t742);
$t743 = $l6 + 272; $t744 = unpack('P', $__astroPHP_M, $t742)[1]; if ($t743 < 0 || $t743 + 8 > $__astroPHP_N) __oob($t743);
__st64($__astroPHP_M, $t743, $t744);
$t745 = $l6 + 312; if ($t745 < 0 || $t745 + 8 > $__astroPHP_N) __oob($t745);
$t746 = $l6 + 264; $t747 = unpack('P', $__astroPHP_M, $t745)[1]; if ($t746 < 0 || $t746 + 8 > $__astroPHP_N) __oob($t746);
__st64($__astroPHP_M, $t746, $t747);
$l22 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$l25 = ($l22 + 4294967292) & 0xFFFFFFFF;
$t748 = $l6 + 328; $t749 = ($l6 + 184) & 0xFFFFFFFF; if ($t748 < 0 || $t748 + 4 > $__astroPHP_N) __oob($t748);
$__astroPHP_M[$t748] = chr($t749 & 255); $__astroPHP_M[$t748 + 1] = chr(($t749 >> 8) & 255); $__astroPHP_M[$t748 + 2] = chr(($t749 >> 16) & 255); $__astroPHP_M[$t748 + 3] = chr(($t749 >> 24) & 255);
$t750 = $l6 + 324; $t751 = ($l6 + 248) & 0xFFFFFFFF; if ($t750 < 0 || $t750 + 4 > $__astroPHP_N) __oob($t750);
$__astroPHP_M[$t750] = chr($t751 & 255); $__astroPHP_M[$t750 + 1] = chr(($t751 >> 8) & 255); $__astroPHP_M[$t750 + 2] = chr(($t751 >> 16) & 255); $__astroPHP_M[$t750 + 3] = chr(($t751 >> 24) & 255);
$t752 = $l6 + 320; $t753 = ($l6 + 280) & 0xFFFFFFFF; if ($t752 < 0 || $t752 + 4 > $__astroPHP_N) __oob($t752);
$__astroPHP_M[$t752] = chr($t753 & 255); $__astroPHP_M[$t752 + 1] = chr(($t753 >> 8) & 255); $__astroPHP_M[$t752 + 2] = chr(($t753 >> 16) & 255); $__astroPHP_M[$t752 + 3] = chr(($t753 >> 24) & 255);
$t754 = $l6 + 316; $t755 = ($l6 + 264) & 0xFFFFFFFF; if ($t754 < 0 || $t754 + 4 > $__astroPHP_N) __oob($t754);
$__astroPHP_M[$t754] = chr($t755 & 255); $__astroPHP_M[$t754 + 1] = chr(($t755 >> 8) & 255); $__astroPHP_M[$t754 + 2] = chr(($t755 >> 16) & 255); $__astroPHP_M[$t754 + 3] = chr(($t755 >> 24) & 255);
$t756 = $l6 + 312; $t757 = ($l6 + 168) & 0xFFFFFFFF; if ($t756 < 0 || $t756 + 4 > $__astroPHP_N) __oob($t756);
$__astroPHP_M[$t756] = chr($t757 & 255); $__astroPHP_M[$t756 + 1] = chr(($t757 >> 8) & 255); $__astroPHP_M[$t756 + 2] = chr(($t757 >> 16) & 255); $__astroPHP_M[$t756 + 3] = chr(($t757 >> 24) & 255);
$l5 = 4;
$l2 = ($l6 + 328) & 0xFFFFFFFF;
$l3 = $l2;
$l2 = $l2;
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l20 = $l3;
$l3 = $l5;
do {
do {
do {
$t758 = $l2; if ($t758 < 0 || $t758 + 4 > $__astroPHP_N) __oob($t758);
$l5 = unpack('V', $__astroPHP_M, $t758)[1];
$t759 = $l5 + 12; if ($t759 < 0 || $t759 + 1 > $__astroPHP_N) __oob($t759);
$t760 = ord($__astroPHP_M[$t759]);
if ($t760 === 0) { break 1; } elseif ($t760 === 1) { break 3; } elseif ($t760 === 2) { break 2; } else { break 1; }
} while (false);
$l3 = __mul32($l3, $l11);
$t761 = ($l1 < $l3);
if ($t761) { break 4; }
$l12 = ($l1 - $l3) & 0xFFFFFFFF;
$l15 = ($l3 << (2 & 31)) & 0xFFFFFFFF;
$l19 = ($l8 + $l15) & 0xFFFFFFFF;
do {
do {
$t762 = $l5; if ($t762 < 0 || $t762 + 4 > $__astroPHP_N) __oob($t762);
$t763 = ((unpack('V', $__astroPHP_M, $t762)[1]) === 4294967295);
if ($t763) { break 1; }
$t764 = $l5 + 8; if ($t764 < 0 || $t764 + 4 > $__astroPHP_N) __oob($t764);
$l3 = unpack('V', $__astroPHP_M, $t764)[1];
$t765 = $l5 + 4; if ($t765 < 0 || $t765 + 4 > $__astroPHP_N) __oob($t765);
$l5 = unpack('V', $__astroPHP_M, $t765)[1];
break 2;
} while (false);
do {
$t766 = $l5 + 4; if ($t766 < 0 || $t766 + 4 > $__astroPHP_N) __oob($t766);
$t767 = ((unpack('V', $__astroPHP_M, $t766)[1]) === 1);
if ($t767) { break 1; }
$l3 = 0;
$l5 = 4;
break 2;
} while (false);
$l3 = 1;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
} while (false);
$l16 = $l5;
$t768 = $l6 + 336; $t769 = $l19; if ($t768 < 0 || $t768 + 4 > $__astroPHP_N) __oob($t768);
$__astroPHP_M[$t768] = chr($t769 & 255); $__astroPHP_M[$t768 + 1] = chr(($t769 >> 8) & 255); $__astroPHP_M[$t768 + 2] = chr(($t769 >> 16) & 255); $__astroPHP_M[$t768 + 3] = chr(($t769 >> 24) & 255);
$l14 = $l3;
$l5 = (($l12 < $l14)) ? $l12 : $l14;
$l13 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$l24 = ($l19 + $l13) & 0xFFFFFFFF;
$t770 = $l6 + 340; $t771 = $l24; if ($t770 < 0 || $t770 + 4 > $__astroPHP_N) __oob($t770);
$__astroPHP_M[$t770] = chr($t771 & 255); $__astroPHP_M[$t770 + 1] = chr(($t771 >> 8) & 255); $__astroPHP_M[$t770 + 2] = chr(($t771 >> 16) & 255); $__astroPHP_M[$t770 + 3] = chr(($t771 >> 24) & 255);
do {
do {
$t772 = C1849::f1849(($l6 + 336) & 0xFFFFFFFF);
$l3 = $t772;
$l5 = (($l3 < $l5)) ? $l3 : $l5;
$t773 = ($l5 === 0);
if ($t773) { break 1; }
$l3 = 0;
$l2 = 0;
do {
do {
$t774 = ($l5 === 1);
if ($t774) { break 1; }
$l23 = $l5 & 1;
$l18 = $l5 & 4294967294;
$l3 = $l16;
$l5 = $l19;
$l2 = 0;
$l4 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
$t775 = $l5; if ($t775 < 0 || $t775 + 4 > $__astroPHP_N) __oob($t775);
$l0 = unpack('V', $__astroPHP_M, $t775)[1];
$l3 = $l3;
$t776 = $l3; if ($t776 < 0 || $t776 + 4 > $__astroPHP_N) __oob($t776);
$l9 = unpack('V', $__astroPHP_M, $t776)[1];
$l10 = ($l0 - $l9) & 0xFFFFFFFF;
$l2 = $l2;
$t777 = $l5; $t778 = ($l10 - $l2) & 0xFFFFFFFF; if ($t777 < 0 || $t777 + 4 > $__astroPHP_N) __oob($t777);
$__astroPHP_M[$t777] = chr($t778 & 255); $__astroPHP_M[$t777 + 1] = chr(($t778 >> 8) & 255); $__astroPHP_M[$t777 + 2] = chr(($t778 >> 16) & 255); $__astroPHP_M[$t777 + 3] = chr(($t778 >> 24) & 255);
$l7 = ($l5 + 4) & 0xFFFFFFFF;
$t779 = $l7; if ($t779 < 0 || $t779 + 4 > $__astroPHP_N) __oob($t779);
$t780 = $l7;
$l7 = unpack('V', $__astroPHP_M, $t779)[1];
$t781 = (($l3 + 4) & 0xFFFFFFFF); if ($t781 < 0 || $t781 + 4 > $__astroPHP_N) __oob($t781);
$l17 = unpack('V', $__astroPHP_M, $t781)[1];
$l21 = ($l7 - $l17) & 0xFFFFFFFF;
$l2 = ((int)(($l0 < $l9))) | ((int)(($l10 < $l2)));
$t782 = $t780; $t783 = ($l21 - $l2) & 0xFFFFFFFF; if ($t782 < 0 || $t782 + 4 > $__astroPHP_N) __oob($t782);
$__astroPHP_M[$t782] = chr($t783 & 255); $__astroPHP_M[$t782 + 1] = chr(($t783 >> 8) & 255); $__astroPHP_M[$t782 + 2] = chr(($t783 >> 16) & 255); $__astroPHP_M[$t782 + 3] = chr(($t783 >> 24) & 255);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l9 = ((int)(($l7 < $l17))) | ((int)(($l21 < $l2)));
$l2 = $l9;
$l0 = ($l4 + 2) & 0xFFFFFFFF;
$l4 = $l0;
$t784 = ($l18 !== $l0);
if ($t784) { continue 1; }
break;
}
$l3 = $l9;
$l2 = $l0;
$l5 = $l9;
$t785 = ($l23 === 0);
if ($t785) { break 2; }
} while (false);
$l5 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
$l2 = ($l19 + $l5) & 0xFFFFFFFF;
$t786 = $l2; if ($t786 < 0 || $t786 + 4 > $__astroPHP_N) __oob($t786);
$t787 = $l2;
$l2 = unpack('V', $__astroPHP_M, $t786)[1];
$t788 = (($l16 + $l5) & 0xFFFFFFFF); if ($t788 < 0 || $t788 + 4 > $__astroPHP_N) __oob($t788);
$l5 = unpack('V', $__astroPHP_M, $t788)[1];
$l4 = ($l2 - $l5) & 0xFFFFFFFF;
$l3 = $l3;
$t789 = $t787; $t790 = ($l4 - $l3) & 0xFFFFFFFF; if ($t789 < 0 || $t789 + 4 > $__astroPHP_N) __oob($t789);
$__astroPHP_M[$t789] = chr($t790 & 255); $__astroPHP_M[$t789 + 1] = chr(($t790 >> 8) & 255); $__astroPHP_M[$t789 + 2] = chr(($t790 >> 16) & 255); $__astroPHP_M[$t789 + 3] = chr(($t790 >> 24) & 255);
$l5 = ((int)(($l2 < $l5))) | ((int)(($l4 < $l3)));
} while (false);
$t791 = ($l5 === 0);
if ($t791) { break 1; }
$t792 = ((($l15 + $l13) & 0xFFFFFFFF) === $l22);
if ($t792) { break 2; }
$l3 = ((($l22 - $l15) & 0xFFFFFFFF) - $l13) & 0xFFFFFFFF;
$l5 = $l24;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l3;
$l5 = $l5;
$t793 = $l5; if ($t793 < 0 || $t793 + 4 > $__astroPHP_N) __oob($t793);
$l3 = unpack('V', $__astroPHP_M, $t793)[1];
$t794 = $l5; $t795 = ($l3 + 4294967295) & 0xFFFFFFFF; if ($t794 < 0 || $t794 + 4 > $__astroPHP_N) __oob($t794);
$__astroPHP_M[$t794] = chr($t795 & 255); $__astroPHP_M[$t794 + 1] = chr(($t795 >> 8) & 255); $__astroPHP_M[$t794 + 2] = chr(($t795 >> 16) & 255); $__astroPHP_M[$t794 + 3] = chr(($t795 >> 24) & 255);
$t796 = $l3;
if ($t796) { break 2; }
$l2 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l3 = $l2;
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$t797 = ($l2 === 0);
if ($t797) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t798 = ($l14 <= $l12);
if ($t798) { break 3; }
$l5 = ((($l14 << (2 & 31)) & 0xFFFFFFFF) - $l13) & 0xFFFFFFFF;
$l3 = ($l16 + $l13) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
$l3 = $l3;
$t799 = $l3; if ($t799 < 0 || $t799 + 4 > $__astroPHP_N) __oob($t799);
$t800 = unpack('V', $__astroPHP_M, $t799)[1];
if ($t800) { break 2; }
$l2 = ($l5 + 4294967292) & 0xFFFFFFFF;
$l5 = $l2;
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$t801 = ($l2 === 0);
if ($t801) { break 4; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1105512, 105, 1105564);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = __mul32($l3, $l11);
$t802 = ($l1 < $l3);
if ($t802) { break 4; }
$l2 = ($l1 - $l3) & 0xFFFFFFFF;
do {
do {
$t803 = $l5; if ($t803 < 0 || $t803 + 4 > $__astroPHP_N) __oob($t803);
$t804 = ((unpack('V', $__astroPHP_M, $t803)[1]) === 4294967295);
if ($t804) { break 1; }
$t805 = $l5 + 8; if ($t805 < 0 || $t805 + 4 > $__astroPHP_N) __oob($t805);
$l4 = unpack('V', $__astroPHP_M, $t805)[1];
$t806 = $l5 + 4; if ($t806 < 0 || $t806 + 4 > $__astroPHP_N) __oob($t806);
$l5 = unpack('V', $__astroPHP_M, $t806)[1];
break 2;
} while (false);
do {
$t807 = $l5 + 4; if ($t807 < 0 || $t807 + 4 > $__astroPHP_N) __oob($t807);
$t808 = ((unpack('V', $__astroPHP_M, $t807)[1]) === 1);
if ($t808) { break 1; }
$l4 = 0;
$l5 = 4;
break 2;
} while (false);
$l4 = 1;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
} while (false);
$l18 = $l5;
$l5 = $l4;
$t809 = ($l5 > $l2);
if ($t809) { break 5; }
$l12 = ($l3 << (2 & 31)) & 0xFFFFFFFF;
$l21 = ($l8 + $l12) & 0xFFFFFFFF;
$t810 = $l6 + 336; $t811 = $l21; if ($t810 < 0 || $t810 + 4 > $__astroPHP_N) __oob($t810);
$__astroPHP_M[$t810] = chr($t811 & 255); $__astroPHP_M[$t810 + 1] = chr(($t811 >> 8) & 255); $__astroPHP_M[$t810 + 2] = chr(($t811 >> 16) & 255); $__astroPHP_M[$t810 + 3] = chr(($t811 >> 24) & 255);
$l19 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$l14 = ($l21 + $l19) & 0xFFFFFFFF;
$t812 = $l6 + 340; $t813 = $l14; if ($t812 < 0 || $t812 + 4 > $__astroPHP_N) __oob($t812);
$__astroPHP_M[$t812] = chr($t813 & 255); $__astroPHP_M[$t812 + 1] = chr(($t813 >> 8) & 255); $__astroPHP_M[$t812 + 2] = chr(($t813 >> 16) & 255); $__astroPHP_M[$t812 + 3] = chr(($t813 >> 24) & 255);
$t814 = C1849::f1849(($l6 + 336) & 0xFFFFFFFF);
$l3 = $t814;
$l5 = (($l3 < $l5)) ? $l3 : $l5;
$t815 = ($l5 === 0);
if ($t815) { break 1; }
$l3 = 0;
$l2 = 0;
do {
do {
$t816 = ($l5 === 1);
if ($t816) { break 1; }
$l13 = $l5 & 1;
$l17 = $l5 & 4294967294;
$l3 = $l18;
$l5 = $l21;
$l4 = 0;
$l0 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
$l3 = $l3;
$t817 = $l3; if ($t817 < 0 || $t817 + 4 > $__astroPHP_N) __oob($t817);
$l9 = unpack('V', $__astroPHP_M, $t817)[1];
$t818 = $l5; if ($t818 < 0 || $t818 + 4 > $__astroPHP_N) __oob($t818);
$l2 = ($l9 + (unpack('V', $__astroPHP_M, $t818)[1])) & 0xFFFFFFFF;
$l10 = ($l2 + $l4) & 0xFFFFFFFF;
$t819 = $l5; $t820 = $l10; if ($t819 < 0 || $t819 + 4 > $__astroPHP_N) __oob($t819);
$__astroPHP_M[$t819] = chr($t820 & 255); $__astroPHP_M[$t819 + 1] = chr(($t820 >> 8) & 255); $__astroPHP_M[$t819 + 2] = chr(($t820 >> 16) & 255); $__astroPHP_M[$t819 + 3] = chr(($t820 >> 24) & 255);
$l4 = ($l5 + 4) & 0xFFFFFFFF;
$t821 = (($l3 + 4) & 0xFFFFFFFF); if ($t821 < 0 || $t821 + 4 > $__astroPHP_N) __oob($t821);
$l7 = unpack('V', $__astroPHP_M, $t821)[1];
$t822 = $l4; if ($t822 < 0 || $t822 + 4 > $__astroPHP_N) __oob($t822);
$t823 = $l4;
$l4 = ($l7 + (unpack('V', $__astroPHP_M, $t822)[1])) & 0xFFFFFFFF;
$l2 = ($l4 + ((((int)(($l2 < $l9))) | ((int)(($l10 < $l2)))) & 1)) & 0xFFFFFFFF;
$t824 = $t823; $t825 = $l2; if ($t824 < 0 || $t824 + 4 > $__astroPHP_N) __oob($t824);
$__astroPHP_M[$t824] = chr($t825 & 255); $__astroPHP_M[$t824 + 1] = chr(($t825 >> 8) & 255); $__astroPHP_M[$t824 + 2] = chr(($t825 >> 16) & 255); $__astroPHP_M[$t824 + 3] = chr(($t825 >> 24) & 255);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l9 = ((int)(($l4 < $l7))) | ((int)(($l2 < $l4)));
$l10 = $l9 & 1;
$l4 = $l10;
$l2 = ($l0 + 2) & 0xFFFFFFFF;
$l0 = $l2;
$t826 = ($l17 !== $l2);
if ($t826) { continue 1; }
break;
}
$l3 = $l10;
$l2 = $l2;
$l5 = $l9;
$t827 = ($l13 === 0);
if ($t827) { break 2; }
} while (false);
$l5 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
$l2 = ($l21 + $l5) & 0xFFFFFFFF;
$t828 = (($l18 + $l5) & 0xFFFFFFFF); if ($t828 < 0 || $t828 + 4 > $__astroPHP_N) __oob($t828);
$l4 = unpack('V', $__astroPHP_M, $t828)[1];
$t829 = $l2; if ($t829 < 0 || $t829 + 4 > $__astroPHP_N) __oob($t829);
$l5 = ($l4 + (unpack('V', $__astroPHP_M, $t829)[1])) & 0xFFFFFFFF;
$l3 = ($l5 + $l3) & 0xFFFFFFFF;
$t830 = $l2; $t831 = $l3; if ($t830 < 0 || $t830 + 4 > $__astroPHP_N) __oob($t830);
$__astroPHP_M[$t830] = chr($t831 & 255); $__astroPHP_M[$t830 + 1] = chr(($t831 >> 8) & 255); $__astroPHP_M[$t830 + 2] = chr(($t831 >> 16) & 255); $__astroPHP_M[$t830 + 3] = chr(($t831 >> 24) & 255);
$l5 = ((int)(($l5 < $l4))) | ((int)(($l3 < $l5)));
} while (false);
$t832 = ($l5 === 0);
if ($t832) { break 1; }
$t833 = ((($l12 + $l19) & 0xFFFFFFFF) === $l22);
if ($t833) { break 1; }
$l2 = ((($l25 - $l12) & 0xFFFFFFFF) - $l19) & 0xFFFFFFFF;
$l5 = $l14;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l2;
$l5 = $l5;
$t834 = $l5; if ($t834 < 0 || $t834 + 4 > $__astroPHP_N) __oob($t834);
$l2 = unpack('V', $__astroPHP_M, $t834)[1];
$t835 = $l5; $t836 = ($l2 + 1) & 0xFFFFFFFF; if ($t835 < 0 || $t835 + 4 > $__astroPHP_N) __oob($t835);
$__astroPHP_M[$t835] = chr($t836 & 255); $__astroPHP_M[$t835 + 1] = chr(($t836 >> 8) & 255); $__astroPHP_M[$t835 + 2] = chr(($t836 >> 16) & 255); $__astroPHP_M[$t835 + 3] = chr(($t836 >> 24) & 255);
$t837 = ($l2 !== 4294967295);
if ($t837) { break 2; }
$l2 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$t838 = $l3;
if ($t838) { continue 1; }
break;
}
} while (false);
$l2 = ($l20 + 4294967292) & 0xFFFFFFFF;
$l4 = (int)(((($l6 + 312) & 0xFFFFFFFF) === $l20));
$l3 = ($l4) ? $l20 : $l2;
$l5 = (($l3 - (($l6 + 312) & 0xFFFFFFFF)) & 0xFFFFFFFF) >> (2 & 31);
$l3 = $l3;
$l2 = $l2;
$t839 = $l4;
if ($t839) { break 5; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1872::f1872($l3, $l1, $l1, 1105728);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1872::f1872($l3, $l1, $l1, 1105744);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1105408, 19, 1106348);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t840 = $l6 + 280; if ($t840 < 0 || $t840 + 4 > $__astroPHP_N) __oob($t840);
$l5 = unpack('V', $__astroPHP_M, $t840)[1];
$t841 = ($l5 === 4294967295);
if ($t841) { break 1; }
$t842 = ($l5 === 0);
if ($t842) { break 1; }
$t843 = $l6 + 284; if ($t843 < 0 || $t843 + 4 > $__astroPHP_N) __oob($t843);
C84::f84(unpack('V', $__astroPHP_M, $t843)[1], ($l5 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
do {
$t844 = $l6 + 264; if ($t844 < 0 || $t844 + 4 > $__astroPHP_N) __oob($t844);
$l5 = unpack('V', $__astroPHP_M, $t844)[1];
$t845 = ($l5 === 4294967295);
if ($t845) { break 1; }
$t846 = ($l5 === 0);
if ($t846) { break 1; }
$t847 = $l6 + 268; if ($t847 < 0 || $t847 + 4 > $__astroPHP_N) __oob($t847);
C84::f84(unpack('V', $__astroPHP_M, $t847)[1], ($l5 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
do {
$t848 = $l6 + 248; if ($t848 < 0 || $t848 + 4 > $__astroPHP_N) __oob($t848);
$l5 = unpack('V', $__astroPHP_M, $t848)[1];
$t849 = ($l5 === 4294967295);
if ($t849) { break 1; }
$t850 = ($l5 === 0);
if ($t850) { break 1; }
$t851 = $l6 + 252; if ($t851 < 0 || $t851 + 4 > $__astroPHP_N) __oob($t851);
C84::f84(unpack('V', $__astroPHP_M, $t851)[1], ($l5 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
do {
$t852 = $l6 + 184; if ($t852 < 0 || $t852 + 4 > $__astroPHP_N) __oob($t852);
$l5 = unpack('V', $__astroPHP_M, $t852)[1];
$t853 = ($l5 === 4294967295);
if ($t853) { break 1; }
$t854 = ($l5 === 0);
if ($t854) { break 1; }
$t855 = $l6 + 188; if ($t855 < 0 || $t855 + 4 > $__astroPHP_N) __oob($t855);
C84::f84(unpack('V', $__astroPHP_M, $t855)[1], ($l5 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$t856 = $l6 + 168; if ($t856 < 0 || $t856 + 4 > $__astroPHP_N) __oob($t856);
$l5 = unpack('V', $__astroPHP_M, $t856)[1];
$t857 = ($l5 === 4294967295);
if ($t857) { break 3; }
$t858 = ($l5 === 0);
if ($t858) { break 3; }
$t859 = $l6 + 172; if ($t859 < 0 || $t859 + 4 > $__astroPHP_N) __oob($t859);
C84::f84(unpack('V', $__astroPHP_M, $t859)[1], ($l5 << (2 & 31)) & 0xFFFFFFFF, 4);
break 3;
} while (false);
$l5 = $l0 >> (1 & 31);
C994::f994($l8, $l1, $l2, $l3, $l10, $l5);
do {
$t860 = ($l1 < $l5);
if ($t860) { break 1; }
$l4 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$l7 = ($l8 + $l4) & 0xFFFFFFFF;
$l1 = ($l1 - $l5) & 0xFFFFFFFF;
$l2 = $l2;
$l3 = $l3;
$l4 = ($l10 + $l4) & 0xFFFFFFFF;
$l5 = ($l0 - $l5) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
C1872::f1872($l5, $l1, $l1, 1105808);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l6 + 352) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
