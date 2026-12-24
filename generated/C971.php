<?php
namespace AstroPHP\Internal\Generated;
final class C971 {
public static function f971($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l7 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l7;
do {
do {
do {
do {
$t0 = ($l4 < 16);
if ($t0) { break 1; }
$l8 = ($l1 + 24) & 0xFFFFFFFF;
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l9 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ((unpack('V', $__astroPHP_M, $t2)[1]) !== 1);
if ($t3) { break 2; }
do {
$t4 = $l6;
if ($t4) { break 1; }
$l10 = 1;
$l11 = 0;
break 4;
} while (false);
do {
$t5 = ($l6 <= $l4);
if ($t5) { break 1; }
$l10 = 0;
break 4;
} while (false);
$l12 = ($l6 + 4294967295) & 0xFFFFFFFF;
$t6 = $l1 + 16; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l13 = unpack('V', $__astroPHP_M, $t6)[1];
$l14 = ($l3 + $l13) & 0xFFFFFFFF;
$t7 = $l1 + 8; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$l25 = unpack('P', $__astroPHP_M, $t7)[1];
$t8 = $l1 + 24; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l15 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l2 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l16 = unpack('V', $__astroPHP_M, $t9)[1];
$l1 = 0;
$t10 = $l2; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l17 = unpack('V', $__astroPHP_M, $t10)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l11 = $l1;
$l10 = $l16;
do {
do {
do {
do {
$l16 = $l17;
$t11 = $l16;
if ($t11) { break 1; }
$l16 = $l10;
$l1 = 0;
break 2;
} while (false);
$t12 = ($l16 < 51);
if ($t12) { break 2; }
$t13 = ($l10 >= (((($l16 << (3 & 31)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
if ($t13) { break 2; }
$t14 = $l2; $t15 = 0; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$l16 = $l10;
$l1 = 0;
} while (false);
$l17 = $l11;
break 2;
} while (false);
do {
$t16 = ($l4 < $l11);
if ($t16) { break 1; }
$l1 = ($l4 - $l11) & 0xFFFFFFFF;
(__indirect($l15, 'I32,I32,I32,I32->'))($l7, $l8, ($l3 + $l11) & 0xFFFFFFFF, $l1);
$t17 = $l7 + 4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l17 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l7; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l18 = unpack('V', $__astroPHP_M, $t18)[1];
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l19 = ($l16) ? $l16 : 4294967295;
$t19 = $l2; $t20 = $l19; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$l16 = $l18 & 1;
$l1 = ($l10 + (($l16) ? $l17 : $l1)) & 0xFFFFFFFF;
$l10 = (($l1 < $l10)) ? 4294967295 : $l1;
$t21 = $l2 + 4; $t22 = $l10; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
do {
$t23 = $l16;
if ($t23) { break 1; }
$l10 = 0;
break 7;
} while (false);
$l16 = $l10;
$l1 = $l19;
$l18 = ($l17 + $l11) & 0xFFFFFFFF;
$l17 = $l18;
$l10 = 0;
$t24 = ((($l18 + $l6) & 0xFFFFFFFF) <= $l4);
if ($t24) { break 2; }
break 6;
} while (false);
C1872::f1872($l11, $l4, $l4, 1104732);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l19 = $l1;
$l20 = $l16;
$l18 = $l17;
$l11 = ($l18 + $l12) & 0xFFFFFFFF;
$t25 = ($l11 >= $l4);
if ($t25) { break 5; }
$l10 = $l6;
do {
do {
$t26 = (($l3 + $l11) & 0xFFFFFFFF); if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$t27 = (((__shru64($l25, (ord($__astroPHP_M[$t26])))) & 1) === 0);
if ($t27) { break 1; }
$l16 = $l6;
$l10 = $l5;
$l1 = $l18;
$l11 = $l13;
do {
do {
do {
do {
$t28 = ($l13 >= $l6);
if ($t28) { break 1; }
while (true) {
\AstroPHP\Internal\Budget::tick();
$l10 = $l10;
$l16 = $l16;
$l11 = $l1;
$t29 = ((($l13 + $l11) & 0xFFFFFFFF) >= $l4);
if ($t29) { break 3; }
$t30 = (($l10 + $l13) & 0xFFFFFFFF); if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$t31 = (($l14 + $l11) & 0xFFFFFFFF); if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$t32 = ((ord($__astroPHP_M[$t30])) !== (ord($__astroPHP_M[$t31])));
if ($t32) { break 4; }
$l17 = ($l16 + 4294967295) & 0xFFFFFFFF;
$l16 = $l17;
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l1 = ($l11 + 1) & 0xFFFFFFFF;
$t33 = ($l13 !== $l17);
if ($t33) { continue 1; }
break;
}
$l11 = $l13;
} while (false);
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l11 = $l11;
$t34 = $l11;
if ($t34) { break 1; }
$l10 = 1;
$l11 = $l18;
break 12;
} while (false);
$l10 = ($l11 + 4294967295) & 0xFFFFFFFF;
$t35 = ($l10 >= $l6);
if ($t35) { break 5; }
$l16 = ($l10 + $l18) & 0xFFFFFFFF;
$t36 = ($l16 >= $l4);
if ($t36) { break 2; }
$l11 = ($l11 - ((int)(($l11 !== 0)))) & 0xFFFFFFFF;
$t37 = (($l5 + $l10) & 0xFFFFFFFF); if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$t38 = (($l3 + $l16) & 0xFFFFFFFF); if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$t39 = ((ord($__astroPHP_M[$t37])) === (ord($__astroPHP_M[$t38])));
if ($t39) { continue 1; }
break;
}
$l10 = $l9;
break 5;
} while (false);
C1881::f1881($l16, $l4, 1104796);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = ($l13 + $l18) & 0xFFFFFFFF;
C1881::f1881((($l4 > $l11)) ? $l4 : $l11, $l4, 1104764);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = ($l11 + 1) & 0xFFFFFFFF;
break 3;
} while (false);
C1881::f1881($l10, $l6, 1104780);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = ($l10 + $l18) & 0xFFFFFFFF;
} while (false);
$l16 = $l20;
$l18 = $l11;
$l1 = $l18;
$l17 = $l19;
$l10 = 0;
$t40 = ((($l18 + $l6) & 0xFFFFFFFF) <= $l4);
if ($t40) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t41 = ($l6 <= $l4);
if ($t41) { break 1; }
$l10 = 0;
break 3;
} while (false);
$l16 = ($l3 + $l6) & 0xFFFFFFFF;
$l17 = ($l3 + $l4) & 0xFFFFFFFF;
$l13 = 0;
do {
$t42 = ($l6 === 0);
if ($t42) { break 1; }
$l4 = $l3;
$l11 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
$t43 = $l4; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$l11 = ((($l11 << (1 & 31)) & 0xFFFFFFFF) + (ord($__astroPHP_M[$t43]))) & 0xFFFFFFFF;
$l13 = $l11;
$l10 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = $l10;
$l11 = $l11;
$t44 = ($l10 < $l16);
if ($t44) { continue 1; }
break;
}
} while (false);
$l17 = ($l17 - $l6) & 0xFFFFFFFF;
$t45 = $l1 + 44; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l18 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = $l1 + 40; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l1 = unpack('V', $__astroPHP_M, $t46)[1];
$l10 = 0;
$l13 = $l13;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l11 = $l10;
$l4 = ($l3 + $l11) & 0xFFFFFFFF;
do {
$l13 = $l13;
$t47 = ($l1 !== $l13);
if ($t47) { break 1; }
$t48 = C963::f963($l4, $l5, $l6);
$t49 = ($t48 === 0);
if ($t49) { break 1; }
$l10 = 1;
$l11 = $l11;
break 4;
} while (false);
do {
$t50 = ($l4 < $l17);
if ($t50) { break 1; }
$l10 = 0;
break 4;
} while (false);
$l10 = ($l11 + 1) & 0xFFFFFFFF;
$t51 = $l4; if ($t51 < 0 || $t51 + 1 > $__astroPHP_N) __oob($t51);
$t52 = (($l16 + $l11) & 0xFFFFFFFF); if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$l13 = ((((($l13 - (__mul32($l18, (ord($__astroPHP_M[$t51]))))) & 0xFFFFFFFF) << (1 & 31)) & 0xFFFFFFFF) + (ord($__astroPHP_M[$t52]))) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t53 = $l6;
if ($t53) { break 1; }
$l10 = 1;
$l11 = 0;
break 2;
} while (false);
do {
$t54 = ($l6 <= $l4);
if ($t54) { break 1; }
$l10 = 0;
break 2;
} while (false);
$l21 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l22 = ($l6 - $l9) & 0xFFFFFFFF;
$t55 = $l1 + 16; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l14 = unpack('V', $__astroPHP_M, $t55)[1];
$l23 = (1 - $l14) & 0xFFFFFFFF;
$t56 = $l1 + 8; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
$l25 = unpack('P', $__astroPHP_M, $t56)[1];
$t57 = $l1 + 24; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l24 = unpack('V', $__astroPHP_M, $t57)[1];
$t58 = $l2 + 4; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l10 = unpack('V', $__astroPHP_M, $t58)[1];
$l11 = 0;
$l13 = 0;
$t59 = $l2; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l16 = unpack('V', $__astroPHP_M, $t59)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l11 = $l11;
$l10 = $l10;
$l13 = $l13;
$l17 = (($l14 > $l13)) ? $l14 : $l13;
do {
do {
do {
do {
$l16 = $l16;
$t60 = $l16;
if ($t60) { break 1; }
$l16 = $l10;
$l1 = 0;
break 2;
} while (false);
$t61 = ($l16 < 51);
if ($t61) { break 2; }
$t62 = ($l10 >= (((($l16 << (3 & 31)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
if ($t62) { break 2; }
$t63 = $l2; $t64 = 0; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$l16 = $l10;
$l1 = 0;
} while (false);
$l17 = $l17;
$l13 = $l13;
$l20 = $l11;
break 2;
} while (false);
do {
$t65 = ($l4 < $l11);
if ($t65) { break 1; }
$l13 = ($l4 - $l11) & 0xFFFFFFFF;
(__indirect($l24, 'I32,I32,I32,I32->'))(($l7 + 8) & 0xFFFFFFFF, $l8, ($l3 + $l11) & 0xFFFFFFFF, $l13);
$t66 = $l7 + 12; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l18 = unpack('V', $__astroPHP_M, $t66)[1];
$t67 = $l7 + 8; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l1 = unpack('V', $__astroPHP_M, $t67)[1];
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l17 = ($l16) ? $l16 : 4294967295;
$t68 = $l2; $t69 = $l17; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$l16 = $l1 & 1;
$l13 = ($l10 + (($l16) ? $l18 : $l13)) & 0xFFFFFFFF;
$l10 = (($l13 < $l10)) ? 4294967295 : $l13;
$t70 = $l2 + 4; $t71 = $l10; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
do {
$t72 = $l16;
if ($t72) { break 1; }
$l10 = 0;
break 5;
} while (false);
$l16 = $l10;
$l1 = $l17;
$l17 = $l14;
$l13 = 0;
$l18 = ($l18 + $l11) & 0xFFFFFFFF;
$l20 = $l18;
$l10 = 0;
$t73 = ((($l18 + $l6) & 0xFFFFFFFF) <= $l4);
if ($t73) { break 2; }
break 4;
} while (false);
C1872::f1872($l11, $l4, $l4, 1104812);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l18 = $l13;
$l19 = $l17;
$l12 = $l1;
$l15 = $l16;
do {
$l17 = $l20;
$l11 = ($l17 + $l21) & 0xFFFFFFFF;
$t74 = ($l11 < $l4);
if ($t74) { break 1; }
C1881::f1881($l11, $l4, 1104828);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
$t75 = (($l3 + $l11) & 0xFFFFFFFF); if ($t75 < 0 || $t75 + 1 > $__astroPHP_N) __oob($t75);
$t76 = (((__shru64($l25, (ord($__astroPHP_M[$t75])))) & 1) === 0);
if ($t76) { break 1; }
$t77 = ($l6 <= $l19);
if ($t77) { break 3; }
$l13 = ($l6 - $l19) & 0xFFFFFFFF;
$l11 = ($l5 + $l19) & 0xFFFFFFFF;
$l10 = ($l19 + $l17) & 0xFFFFFFFF;
$l16 = ($l23 + $l19) & 0xFFFFFFFF;
break 2;
} while (false);
$l13 = 0;
$l11 = ($l17 + $l6) & 0xFFFFFFFF;
break 4;
} while (false);
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l16 = $l16;
$l11 = $l11;
$l13 = $l13;
$l10 = $l10;
$t78 = ($l10 >= $l4);
if ($t78) { break 2; }
do {
$t79 = $l11; if ($t79 < 0 || $t79 + 1 > $__astroPHP_N) __oob($t79);
$t80 = (($l3 + $l10) & 0xFFFFFFFF); if ($t80 < 0 || $t80 + 1 > $__astroPHP_N) __oob($t80);
$t81 = ((ord($__astroPHP_M[$t79])) !== (ord($__astroPHP_M[$t80])));
if ($t81) { break 1; }
$l1 = ($l13 + 4294967295) & 0xFFFFFFFF;
$l13 = $l1;
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$t82 = ($l1 === 0);
if ($t82) { break 4; }
continue 2;
} while (false);
break;
}
$l11 = 0;
$l10 = $l16;
break 3;
} while (false);
$l11 = ($l19 + $l17) & 0xFFFFFFFF;
C1881::f1881((($l4 > $l11)) ? $l4 : $l11, $l4, 1104844);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t83 = ($l14 <= $l18);
if ($t83) { break 1; }
$l13 = ($l3 + $l17) & 0xFFFFFFFF;
$l11 = $l14;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l11 = $l11;
$t84 = ($l11 >= $l6);
if ($t84) { break 3; }
do {
do {
$l10 = ($l17 + $l11) & 0xFFFFFFFF;
$t85 = ($l10 >= $l4);
if ($t85) { break 1; }
$t86 = (($l5 + $l11) & 0xFFFFFFFF); if ($t86 < 0 || $t86 + 1 > $__astroPHP_N) __oob($t86);
$t87 = (($l13 + $l11) & 0xFFFFFFFF); if ($t87 < 0 || $t87 + 1 > $__astroPHP_N) __oob($t87);
$t88 = ((ord($__astroPHP_M[$t86])) === (ord($__astroPHP_M[$t87])));
if ($t88) { break 2; }
$l11 = $l22;
$l10 = $l9;
break 7;
} while (false);
C1881::f1881($l10, $l4, 1104876);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = ($l11 + 4294967295) & 0xFFFFFFFF;
$l11 = $l10;
$t89 = ($l10 > $l18);
if ($t89) { continue 1; }
break;
}
} while (false);
$t90 = ($l18 >= $l6);
if ($t90) { break 2; }
do {
$l13 = ($l17 + $l18) & 0xFFFFFFFF;
$t91 = ($l13 >= $l4);
if ($t91) { break 1; }
$l11 = $l22;
$l10 = $l9;
$t92 = (($l5 + $l18) & 0xFFFFFFFF); if ($t92 < 0 || $t92 + 1 > $__astroPHP_N) __oob($t92);
$t93 = (($l3 + $l13) & 0xFFFFFFFF); if ($t93 < 0 || $t93 + 1 > $__astroPHP_N) __oob($t93);
$t94 = ((ord($__astroPHP_M[$t92])) !== (ord($__astroPHP_M[$t93])));
if ($t94) { break 4; }
$l10 = 1;
$l11 = $l17;
break 7;
} while (false);
C1881::f1881($l13, $l4, 1104908);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1881::f1881($l11, $l6, 1104860);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1881::f1881($l18, $l6, 1104892);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = $l11;
$l11 = ($l10 + $l17) & 0xFFFFFFFF;
} while (false);
$l10 = $l15;
$l1 = $l11;
$l11 = $l1;
$l13 = $l13;
$l16 = $l12;
$t95 = ((($l1 + $l6) & 0xFFFFFFFF) <= $l4);
if ($t95) { continue 1; }
break;
}
$l10 = 0;
} while (false);
$t96 = $l0 + 4; $t97 = $l11; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l0; $t99 = $l10; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255); $__astroPHP_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroPHP_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroPHP_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$__astroPHP_G0 = ($l7 + 16) & 0xFFFFFFFF;
return;
} while (false);
C1881::f1881($l11, $l4, 1104748);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
