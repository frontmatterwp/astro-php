<?php
namespace AstroPHP\Internal\Generated;
final class C522 {
public static function f522($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l3 = ($__astroPHP_G0 - 112) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1 + 553; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = (ord($__astroPHP_M[$t0])) & 4;
if ($t1) { break 1; }
$t2 = $l1 + 72; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$t3 = $l3 + 72; $t4 = unpack('P', $__astroPHP_M, $t2)[1]; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
__st64($__astroPHP_M, $t3, $t4);
$t5 = $l1 + 64; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = $l3 + 64; $t7 = unpack('P', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
$t8 = $l1 + 56; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l3 + 92; $t10 = unpack('V', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l1 + 206; if ($t11 < 0 || $t11 + 2 > $__astroPHP_N) __oob($t11);
$t12 = $l3 + 100; $t13 = (ord($__astroPHP_M[$t11]) | (ord($__astroPHP_M[$t11 + 1]) << 8)); if ($t12 < 0 || $t12 + 2 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255);
$t14 = $l1 + 36; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l3 + 96; $t16 = unpack('V', $__astroPHP_M, $t14)[1]; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l1 + 160; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l4 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l3 + 84; $t19 = $l4; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l3 + 80; $t21 = ($l4) ? 2147483649 : 2147483648; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
C151::f151(($l3 + 48) & 0xFFFFFFFF, $l1);
C207::f207($l1, ($l3 + 64) & 0xFFFFFFFF);
do {
$t22 = $l3 + 57; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$t23 = ord($__astroPHP_M[$t22]);
if ($t23) { break 1; }
$t24 = $l3 + 56; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$l4 = ord($__astroPHP_M[$t24]);
$t25 = ($l4 === 43);
if ($t25) { break 1; }
$t26 = ($l4 === 75);
if ($t26) { break 1; }
$t27 = C210::f210($l4);
$t28 = $t27;
if ($t28) { break 3; }
} while (false);
C523::f523(($l3 + 8) & 0xFFFFFFFF, $l1, $l2);
$t29 = $l3 + 12; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l1 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = $l3 + 8; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$l2 = ord($__astroPHP_M[$t30]);
break 6;
} while (false);
$t31 = $l1 + 288; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
$l10 = unpack('P', $__astroPHP_M, $t31)[1];
$l2 = ($l10 & 0xFFFFFFFF);
do {
$t32 = $l1 + 296; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$t33 = (((((((unpack('P', $__astroPHP_M, $t32)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t33) { break 1; }
$t34 = $l1 + 298; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$t35 = (((ord($__astroPHP_M[$t34])) & 1) === 0);
if ($t35) { break 1; }
C150::f150($l1, $l2, ((__shru64($l10, 32)) & 0xFFFFFFFF));
} while (false);
$t36 = $l1 + 292; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l1 + 548; $t38 = unpack('V', $__astroPHP_M, $t36)[1]; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
C151::f151(($l3 + 64) & 0xFFFFFFFF, $l1);
$t39 = $l3 + 64; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
$l10 = unpack('P', $__astroPHP_M, $t39)[1];
$t40 = $l3 + 72; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
$l11 = unpack('P', $__astroPHP_M, $t40)[1];
$t41 = $l1 + 296; $t42 = $l11; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
__st64($__astroPHP_M, $t41, $t42);
$t43 = $l1 + 288; $t44 = $l10; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
__st64($__astroPHP_M, $t43, $t44);
$l4 = ($l10 & 0xFFFFFFFF);
$l5 = (($l11 & 0xFFFFFFFF)) & 255;
$l6 = ($l5 + 4294967291) & 0xFFFFFFFF;
$t45 = ($l6 > 31);
if ($t45) { break 2; }
$t46 = ((((1 << ($l6 & 31)) & 0xFFFFFFFF) & 2684355073) === 0);
if ($t46) { break 2; }
break 3;
} while (false);
$t47 = $l1 + 288; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$l10 = unpack('P', $__astroPHP_M, $t47)[1];
$l2 = ($l10 & 0xFFFFFFFF);
do {
do {
$t48 = $l1 + 553; if ($t48 < 0 || $t48 + 1 > $__astroPHP_N) __oob($t48);
$t49 = (__s32((__s8_32(ord($__astroPHP_M[$t48])))) < __s32(0));
if ($t49) { break 1; }
$t50 = C524::f524($l2, ((__shru64($l10, 32)) & 0xFFFFFFFF));
$l5 = $t50;
do {
$t51 = $l1 + 328; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l4 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = $l1 + 320; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = ($l4 !== (unpack('V', $__astroPHP_M, $t52)[1]));
if ($t53) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t54 = $l1 + 324; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = (((unpack('V', $__astroPHP_M, $t54)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t56 = $l5; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l1 + 328; $t58 = ($l4 + 1) & 0xFFFFFFFF; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
break 2;
} while (false);
$t59 = $l1 + 536; $t60 = 1; if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255);
$t61 = C524::f524($l2, ((__shru64($l10, 32)) & 0xFFFFFFFF));
C440::f440($l1, $t61);
} while (false);
C484::f484($l1);
$t62 = $l1 + 553; if ($t62 < 0 || $t62 + 1 > $__astroPHP_N) __oob($t62);
$t63 = $l1 + 553; $t64 = (ord($__astroPHP_M[$t62])) | 4; if ($t63 < 0 || $t63 + 1 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255);
$t65 = $l1 + 288; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
C525::f525(($l3 + 24) & 0xFFFFFFFF, $l1, unpack('V', $__astroPHP_M, $t65)[1]);
$t66 = $l3 + 28; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l4 = unpack('V', $__astroPHP_M, $t66)[1];
$t67 = $l3 + 24; if ($t67 < 0 || $t67 + 1 > $__astroPHP_N) __oob($t67);
$l5 = ord($__astroPHP_M[$t67]);
$t68 = $l1 + 553; if ($t68 < 0 || $t68 + 1 > $__astroPHP_N) __oob($t68);
$t69 = $l1 + 553; $t70 = (ord($__astroPHP_M[$t68])) & 251; if ($t69 < 0 || $t69 + 1 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255);
$t71 = $l1 + 544; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = $l1 + 548; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
C486::f486(($l3 + 16) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t71)[1], $l2, unpack('V', $__astroPHP_M, $t72)[1], $l5, $l4);
$t73 = $l3 + 20; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l1 = unpack('V', $__astroPHP_M, $t73)[1];
$l2 = 13;
break 4;
} while (false);
do {
do {
do {
$t74 = ($l5 + 4294967200) & 0xFFFFFFFF;
if ($t74 === 0) { break 4; } elseif ($t74 === 1) { break 3; } elseif ($t74 === 2) { break 3; } elseif ($t74 === 3) { break 3; } elseif ($t74 === 4) { break 3; } elseif ($t74 === 5) { break 3; } elseif ($t74 === 6) { break 3; } elseif ($t74 === 7) { break 3; } elseif ($t74 === 8) { break 3; } elseif ($t74 === 9) { break 3; } elseif ($t74 === 10) { break 3; } elseif ($t74 === 11) { break 1; } elseif ($t74 === 12) { break 3; } elseif ($t74 === 13) { break 3; } elseif ($t74 === 14) { break 3; } elseif ($t74 === 15) { break 3; } elseif ($t74 === 16) { break 4; } elseif ($t74 === 17) { break 3; } elseif ($t74 === 18) { break 3; } elseif ($t74 === 19) { break 3; } elseif ($t74 === 20) { break 3; } elseif ($t74 === 21) { break 3; } elseif ($t74 === 22) { break 3; } elseif ($t74 === 23) { break 3; } elseif ($t74 === 24) { break 3; } elseif ($t74 === 25) { break 3; } elseif ($t74 === 26) { break 3; } elseif ($t74 === 27) { break 4; } else { break 2; }
} while (false);
$t75 = $l1 + 542; if ($t75 < 0 || $t75 + 1 > $__astroPHP_N) __oob($t75);
$t76 = ord($__astroPHP_M[$t75]);
if ($t76) { break 2; }
break 3;
} while (false);
$t77 = ($l5 === 147);
if ($t77) { break 2; }
} while (false);
C523::f523(($l3 + 32) & 0xFFFFFFFF, $l1, $l4);
$t78 = $l3 + 32; if ($t78 < 0 || $t78 + 1 > $__astroPHP_N) __oob($t78);
$l4 = ord($__astroPHP_M[$t78]);
$t79 = $l3 + 36; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l5 = unpack('V', $__astroPHP_M, $t79)[1];
break 2;
} while (false);
C526::f526(($l3 + 40) & 0xFFFFFFFF, $l1, $l4);
$t80 = $l3 + 40; if ($t80 < 0 || $t80 + 1 > $__astroPHP_N) __oob($t80);
$l4 = ord($__astroPHP_M[$t80]);
$t81 = $l3 + 44; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l5 = unpack('V', $__astroPHP_M, $t81)[1];
} while (false);
$l5 = $l5;
$l6 = $l4;
$t82 = $l1 + 548; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l7 = unpack('V', $__astroPHP_M, $t82)[1];
do {
do {
$t83 = $l1 + 544; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l8 = unpack('V', $__astroPHP_M, $t83)[1];
$t84 = $l8 + 8; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l4 = unpack('V', $__astroPHP_M, $t84)[1];
$t85 = $l4 + 16; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l9 = unpack('V', $__astroPHP_M, $t85)[1];
$t86 = ($l9 >= 20);
if ($t86) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l9 = (($l9 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t87 = $l4; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$t88 = ($l9 < (unpack('V', $__astroPHP_M, $t87)[1]));
if ($t88) { break 1; }
$t89 = $l4 + 16; $t90 = $l9; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$l1 = $l9;
} while (false);
$l4 = $l1;
$l1 = $l4;
do {
$t91 = $l4;
if ($t91) { break 1; }
$t92 = C1786::f1786($l8, 4, 20);
$l1 = $t92;
} while (false);
$l1 = $l1;
$t93 = ($l1 === 0);
if ($t93) { break 2; }
$t94 = $l1 + 16; $t95 = 4294967295; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l1 + 12; $t97 = $l5; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l1 + 8; $t99 = $l6; if ($t98 < 0 || $t98 + 1 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255);
$t100 = $l1 + 4; $t101 = $l7; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255); $__astroPHP_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroPHP_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroPHP_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l1; $t103 = $l2; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$l1 = $l1;
$l2 = 13;
} while (false);
$t104 = $l0; $t105 = $l2; if ($t104 < 0 || $t104 + 1 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255);
$t106 = $l0 + 4; $t107 = $l1; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroPHP_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroPHP_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 112) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
