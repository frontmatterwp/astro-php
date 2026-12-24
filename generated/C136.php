<?php
namespace AstroPHP\Internal\Generated;
final class C136 {
public static function f136($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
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
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = unpack('V', $__astroPHP_M, $t0)[1];
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 2; } else { break 1; }
} while (false);
$t2 = $l1 + 52; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l1 + 48; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l1 + 12; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l5 = ord($__astroPHP_M[$t4]);
$t5 = $l1 + 14; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l6 = ord($__astroPHP_M[$t5]);
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l7 = unpack('V', $__astroPHP_M, $t6)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l9;
$l9 = $l10;
$l7 = $l7;
$l5 = $l5;
do {
do {
do {
$l6 = $l6;
$t7 = (($l6 & 1) === 0);
if ($t7) { break 1; }
$l5 = $l5;
$l6 = $l6;
break 2;
} while (false);
$l11 = $l5 ^ 1;
$t8 = $l1 + 12; $t9 = $l11; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255);
do {
do {
$t10 = ($l7 === 0);
if ($t10) { break 1; }
do {
do {
$t11 = ($l3 > $l7);
if ($t11) { break 1; }
$l12 = (int)(($l3 === $l7));
break 2;
} while (false);
$t12 = (($l4 + $l7) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l12 = (int)((__s32((__s8_32(ord($__astroPHP_M[$t12])))) > __s32(4294967231)));
} while (false);
$l13 = 0;
$t13 = ($l12 === 0);
if ($t13) { break 2; }
} while (false);
$l10 = ($l3 - $l7) & 0xFFFFFFFF;
$l13 = ($l4 + $l7) & 0xFFFFFFFF;
} while (false);
$l10 = $l10;
do {
do {
do {
do {
do {
$l13 = $l13;
$t14 = ($l13 === 0);
if ($t14) { break 1; }
$t15 = ($l10 === 0);
if ($t15) { break 4; }
do {
$t16 = $l13; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$l9 = __s8_32(ord($__astroPHP_M[$t16]));
$t17 = (__s32($l9) <= __s32(4294967295));
if ($t17) { break 1; }
$l10 = $l9 & 255;
break 4;
} while (false);
$l13 = ($l13 + ((int)(($l10 !== 0)))) & 0xFFFFFFFF;
$t18 = $l13; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l10 = (ord($__astroPHP_M[$t18])) & 63;
$l8 = $l9 & 31;
do {
$t19 = ($l9 > 4294967263);
if ($t19) { break 1; }
$l10 = (($l8 << (6 & 31)) & 0xFFFFFFFF) | $l10;
break 4;
} while (false);
$t20 = $l13 + 1; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$l10 = (($l10 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t20])) & 63);
$t21 = ($l9 >= 4294967280);
if ($t21) { break 2; }
$l10 = $l10 | (($l8 << (12 & 31)) & 0xFFFFFFFF);
break 3;
} while (false);
C1898::f1898($l4, $l3, $l7, $l3, 1101576);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t22 = $l13 + 2; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$l10 = ((($l10 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t22])) & 63)) | ((($l8 << (18 & 31)) & 0xFFFFFFFF) & 1835008);
} while (false);
$l10 = $l10;
$t23 = (($l5 & 1) === 0);
if ($t23) { break 2; }
$l5 = $l11;
$l6 = $l6;
$l10 = $l7;
$l9 = $l7;
$l8 = $l7;
$l13 = 0;
break 4;
} while (false);
do {
$t24 = (($l5 & 1) === 0);
if ($t24) { break 1; }
$l5 = $l11;
$l6 = $l6;
$l10 = $l7;
$l9 = $l7;
$l8 = $l7;
$l13 = 0;
break 4;
} while (false);
$t25 = $l1 + 14; $t26 = 1; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255);
$l5 = $l11;
$l6 = 1;
break 2;
} while (false);
$l5 = 1;
do {
$t27 = ($l10 < 128);
if ($t27) { break 1; }
$l5 = 2;
$t28 = ($l10 < 2048);
if ($t28) { break 1; }
$l5 = (($l10 < 65536)) ? 3 : 4;
} while (false);
$l9 = ($l5 + $l7) & 0xFFFFFFFF;
$t29 = $l1 + 4; $t30 = $l9; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$l5 = $l11;
$l6 = $l6;
$l10 = $l9;
$l9 = $l9;
$l8 = $l7;
$l13 = 1;
break 2;
} while (false);
$l10 = $l7;
$l9 = $l9;
$l8 = $l8;
$l13 = 2;
} while (false);
$l5 = $l5;
$l6 = $l6;
$l7 = $l10;
$l11 = $l9;
$l10 = $l11;
$l12 = $l8;
$l9 = $l12;
$l8 = $l13;
$t31 = ($l8 === 1);
if ($t31) { continue 1; }
break;
}
do {
do {
$t32 = $l8;
if ($t32 === 0) { break 1; } elseif ($t32 === 1) { break 6; } elseif ($t32 === 2) { break 2; } else { break 1; }
} while (false);
$t33 = $l0 + 8; $t34 = $l11; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0 + 4; $t36 = $l12; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$l7 = 1;
break 4;
} while (false);
$l7 = 0;
break 3;
} while (false);
$t37 = $l1 + 60; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l5 = unpack('V', $__astroPHP_M, $t37)[1];
$l14 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t38 = $l1 + 56; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l10 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = $l1 + 52; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l3 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = $l1 + 48; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l11 = unpack('V', $__astroPHP_M, $t40)[1];
do {
$t41 = $l1 + 36; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = ((unpack('V', $__astroPHP_M, $t41)[1]) === 4294967295);
if ($t42) { break 1; }
do {
$t43 = $l1 + 28; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l7 = unpack('V', $__astroPHP_M, $t43)[1];
$l9 = ($l7 + $l14) & 0xFFFFFFFF;
$t44 = ($l9 >= $l3);
if ($t44) { break 1; }
$t45 = $l1 + 16; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l4 = unpack('V', $__astroPHP_M, $t45)[1];
$l15 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l16 = (1 - $l4) & 0xFFFFFFFF;
$t46 = $l1 + 24; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l17 = unpack('V', $__astroPHP_M, $t46)[1];
$l18 = ($l5 - $l17) & 0xFFFFFFFF;
$t47 = $l1 + 8; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$l19 = unpack('P', $__astroPHP_M, $t47)[1];
$t48 = $l1 + 36; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l6 = unpack('V', $__astroPHP_M, $t48)[1];
$l9 = $l9;
$l7 = $l7;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l12 = $l7;
$l13 = $l6;
do {
do {
$t49 = (($l11 + $l9) & 0xFFFFFFFF); if ($t49 < 0 || $t49 + 1 > $__astroPHP_N) __oob($t49);
$t50 = (((__shru64($l19, (ord($__astroPHP_M[$t49])))) & 0xFFFFFFFF)) & 1;
if ($t50) { break 1; }
$l7 = ($l12 + $l5) & 0xFFFFFFFF;
$l6 = 0;
break 2;
} while (false);
do {
do {
do {
$l9 = (($l4 > $l13)) ? $l4 : $l13;
$t51 = ($l9 >= $l5);
if ($t51) { break 1; }
$l7 = (((($l9 > $l5)) ? $l9 : $l5) - $l9) & 0xFFFFFFFF;
$l6 = ($l10 + $l9) & 0xFFFFFFFF;
$l9 = ($l12 + $l9) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l7;
$l6 = $l6;
$t52 = $l6; if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$l9 = $l9;
$t53 = (($l11 + $l9) & 0xFFFFFFFF); if ($t53 < 0 || $t53 + 1 > $__astroPHP_N) __oob($t53);
$t54 = ((ord($__astroPHP_M[$t52])) !== (ord($__astroPHP_M[$t53])));
if ($t54) { break 3; }
$l8 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l7 = $l8;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$t55 = $l8;
if ($t55) { continue 1; }
break;
}
} while (false);
do {
do {
$t56 = ($l13 >= $l4);
if ($t56) { break 1; }
$l9 = ($l11 + $l12) & 0xFFFFFFFF;
$l6 = $l15;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l6;
$t57 = ($l7 >= $l5);
if ($t57) { break 5; }
$t58 = (($l10 + $l7) & 0xFFFFFFFF); if ($t58 < 0 || $t58 + 1 > $__astroPHP_N) __oob($t58);
$t59 = (($l9 + $l7) & 0xFFFFFFFF); if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$t60 = ((ord($__astroPHP_M[$t58])) !== (ord($__astroPHP_M[$t59])));
if ($t60) { break 3; }
$l6 = ($l7 + 4294967295) & 0xFFFFFFFF;
$t61 = ($l13 < $l7);
if ($t61) { continue 1; }
break;
}
} while (false);
$t62 = $l1 + 36; $t63 = 0; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l0 + 4; $t65 = $l12; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$l7 = ($l12 + $l5) & 0xFFFFFFFF;
$t66 = $l1 + 28; $t67 = $l7; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l0 + 8; $t69 = $l7; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$l7 = 1;
break 9;
} while (false);
$l7 = ($l12 + $l17) & 0xFFFFFFFF;
$l6 = $l18;
break 3;
} while (false);
$l7 = ($l16 + $l9) & 0xFFFFFFFF;
$l6 = 0;
break 2;
} while (false);
C1881::f1881($l7, $l5, 1079176);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = $l6;
$t70 = $l1 + 36; $t71 = $l6; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$l7 = $l7;
$t72 = $l1 + 28; $t73 = $l7; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$l6 = $l6;
$l8 = ($l7 + $l14) & 0xFFFFFFFF;
$l9 = $l8;
$l7 = $l7;
$t74 = ($l8 < $l3);
if ($t74) { continue 1; }
break;
}
} while (false);
$t75 = $l1 + 28; $t76 = $l3; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$l7 = 0;
break 3;
} while (false);
do {
$t77 = $l1 + 28; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l7 = unpack('V', $__astroPHP_M, $t77)[1];
$l6 = ($l7 + $l14) & 0xFFFFFFFF;
$t78 = ($l6 >= $l3);
if ($t78) { break 1; }
$t79 = $l1 + 16; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l9 = unpack('V', $__astroPHP_M, $t79)[1];
$l17 = (($l9 > $l5)) ? $l9 : $l5;
$l4 = ($l11 + $l9) & 0xFFFFFFFF;
$l12 = ($l9 + 4294967295) & 0xFFFFFFFF;
$t80 = $l1 + 24; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l18 = unpack('V', $__astroPHP_M, $t80)[1];
$t81 = $l1 + 8; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
$l19 = unpack('P', $__astroPHP_M, $t81)[1];
$l6 = $l6;
$l7 = $l7;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l15 = $l7;
do {
do {
$t82 = (($l11 + $l6) & 0xFFFFFFFF); if ($t82 < 0 || $t82 + 1 > $__astroPHP_N) __oob($t82);
$t83 = (((__shru64($l19, (ord($__astroPHP_M[$t82])))) & 1) === 0);
if ($t83) { break 1; }
$l7 = $l17;
$l6 = $l10;
$l8 = $l15;
do {
$t84 = ($l9 >= $l5);
if ($t84) { break 1; }
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l7;
do {
$l6 = $l6;
$t85 = (($l6 + $l9) & 0xFFFFFFFF); if ($t85 < 0 || $t85 + 1 > $__astroPHP_N) __oob($t85);
$l8 = $l8;
$t86 = (($l4 + $l8) & 0xFFFFFFFF); if ($t86 < 0 || $t86 + 1 > $__astroPHP_N) __oob($t86);
$t87 = ((ord($__astroPHP_M[$t85])) === (ord($__astroPHP_M[$t86])));
if ($t87) { break 1; }
$l7 = ($l8 + 1) & 0xFFFFFFFF;
break 5;
} while (false);
$l13 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l7 = $l13;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$t88 = ($l9 !== $l13);
if ($t88) { continue 1; }
break;
}
} while (false);
do {
do {
do {
$t89 = ($l9 === 0);
if ($t89) { break 1; }
$l8 = ($l11 + $l15) & 0xFFFFFFFF;
$l7 = $l12;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l7;
$t90 = ($l12 >= $l5);
if ($t90) { break 4; }
$t91 = (($l10 + $l7) & 0xFFFFFFFF); if ($t91 < 0 || $t91 + 1 > $__astroPHP_N) __oob($t91);
$t92 = (($l8 + $l7) & 0xFFFFFFFF); if ($t92 < 0 || $t92 + 1 > $__astroPHP_N) __oob($t92);
$t93 = ((ord($__astroPHP_M[$t91])) !== (ord($__astroPHP_M[$t92])));
if ($t93) { break 3; }
$l6 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l7 = $l6;
$t94 = ($l6 !== 4294967295);
if ($t94) { continue 1; }
break;
}
} while (false);
$t95 = $l0 + 4; $t96 = $l15; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$l7 = ($l15 + $l5) & 0xFFFFFFFF;
$t97 = $l0 + 8; $t98 = $l7; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255); $__astroPHP_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroPHP_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroPHP_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l1 + 28; $t100 = $l7; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$l7 = 1;
break 8;
} while (false);
$l7 = ($l15 + $l18) & 0xFFFFFFFF;
break 3;
} while (false);
C1881::f1881($l7, $l5, 1079176);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = ($l15 + $l5) & 0xFFFFFFFF;
} while (false);
$l7 = $l7;
$t101 = $l1 + 28; $t102 = $l7; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255); $__astroPHP_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroPHP_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroPHP_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$l8 = ($l7 + $l14) & 0xFFFFFFFF;
$l6 = $l8;
$l7 = $l7;
$t103 = ($l8 < $l3);
if ($t103) { continue 1; }
break;
}
} while (false);
$t104 = $l1 + 28; $t105 = $l3; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255); $__astroPHP_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroPHP_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroPHP_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$l7 = 0;
break 2;
} while (false);
do {
$t106 = $l1 + 52; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$l8 = unpack('V', $__astroPHP_M, $t106)[1];
$t107 = $l1 + 4; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$l7 = unpack('V', $__astroPHP_M, $t107)[1];
$t108 = ($l8 > $l7);
if ($t108) { break 1; }
$l7 = 0;
break 2;
} while (false);
$t109 = $l1 + 48; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$l6 = ((unpack('V', $__astroPHP_M, $t109)[1]) + $l7) & 0xFFFFFFFF;
$t110 = $l1 + 12; if ($t110 < 0 || $t110 + 1 > $__astroPHP_N) __oob($t110);
$l5 = ord($__astroPHP_M[$t110]);
do {
do {
do {
$l10 = ($l8 - $l7) & 0xFFFFFFFF;
$t111 = ($l10 > 7);
if ($t111) { break 1; }
$t112 = ($l8 === $l7);
if ($t112) { break 3; }
$l9 = $l5 & 255;
$l7 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l7 = $l7;
$t113 = (($l6 + $l7) & 0xFFFFFFFF); if ($t113 < 0 || $t113 + 1 > $__astroPHP_N) __oob($t113);
$t114 = ((ord($__astroPHP_M[$t113])) !== $l9);
if ($t114) { break 1; }
$l7 = $l7;
break 4;
} while (false);
$l5 = ($l7 + 1) & 0xFFFFFFFF;
$l7 = $l5;
$t115 = ($l10 !== $l5);
if ($t115) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1908::f1908(($l2 + 8) & 0xFFFFFFFF, $l5, $l6, $l10);
$t116 = $l2 + 8; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$t117 = ((unpack('V', $__astroPHP_M, $t116)[1]) !== 1);
if ($t117) { break 2; }
$t118 = $l2 + 12; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$l7 = unpack('V', $__astroPHP_M, $t118)[1];
} while (false);
$t119 = $l1 + 4; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$l7 = ((unpack('V', $__astroPHP_M, $t119)[1]) + $l7) & 0xFFFFFFFF;
$t120 = $l0 + 4; $t121 = $l7; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255); $__astroPHP_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroPHP_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroPHP_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t122 = $l0 + 8; $t123 = $l7; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$__astroPHP_M[$t122] = chr($t123 & 255); $__astroPHP_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroPHP_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroPHP_M[$t122 + 3] = chr(($t123 >> 24) & 255);
$t124 = $l1 + 4; $t125 = $l7; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$__astroPHP_M[$t124] = chr($t125 & 255); $__astroPHP_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroPHP_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroPHP_M[$t124 + 3] = chr(($t125 >> 24) & 255);
$l7 = 1;
break 2;
} while (false);
$t126 = $l1 + 4; $t127 = $l8; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255); $__astroPHP_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroPHP_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroPHP_M[$t126 + 3] = chr(($t127 >> 24) & 255);
$l7 = 0;
} while (false);
$t128 = $l0; $t129 = $l7; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$__astroPHP_M[$t128] = chr($t129 & 255); $__astroPHP_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroPHP_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroPHP_M[$t128 + 3] = chr(($t129 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
