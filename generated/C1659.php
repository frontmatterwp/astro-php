<?php
namespace AstroPHP\Internal\Generated;
final class C1659 {
public static function f1659($l0, $l1, $l2) {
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
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l3 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
$t0 = $l1 + 48; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) === 1);
if ($t1) { break 1; }
$l4 = 2;
break 2;
} while (false);
do {
do {
$t2 = $l1 + 20; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l4 >= $l5);
if ($t4) { break 1; }
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l6 = ((unpack('V', $__astroPHP_M, $t5)[1]) + (($l4 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t6 = $l6 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ((unpack('V', $__astroPHP_M, $t6)[1]) !== 112);
if ($t7) { break 1; }
$l7 = $l6;
$l4 = $l4;
$l6 = 0;
break 2;
} while (false);
do {
$t8 = $l1 + 20; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l6 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l6 < $l5);
if ($t9) { break 1; }
$l4 = 2;
break 3;
} while (false);
$l4 = 2;
$t10 = $l1 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l7 = ((unpack('V', $__astroPHP_M, $t10)[1]) + (($l6 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t11 = $l7 + 8; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ((unpack('V', $__astroPHP_M, $t11)[1]) !== 80);
if ($t12) { break 2; }
$l7 = $l7;
$l4 = $l6;
$l6 = 1;
} while (false);
$l8 = $l6;
$t13 = $l7 + 4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l1 + 24; $t15 = unpack('V', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$l9 = $l4;
$l4 = ($l9 + 1) & 0xFFFFFFFF;
$t16 = $l1 + 20; $t17 = $l4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
do {
$t18 = ($l4 >= $l5);
if ($t18) { break 1; }
$t19 = $l1 + 4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l4 = ((unpack('V', $__astroPHP_M, $t19)[1]) + (($l4 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t20 = $l4 + 8; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = ((unpack('V', $__astroPHP_M, $t20)[1]) !== 123);
if ($t21) { break 1; }
$t22 = $l4 + 4; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l10 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = $l1 + 24; $t24 = $l10; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$l11 = ($l9 + 2) & 0xFFFFFFFF;
$t25 = $l1 + 20; $t26 = $l11; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
do {
do {
do {
do {
do {
do {
do {
$t27 = ($l11 < $l5);
if ($t27) { break 1; }
$l6 = 0;
break 2;
} while (false);
$l12 = ((($l5 - $l9) & 0xFFFFFFFF) + 4294967294) & 0xFFFFFFFF;
$t28 = $l1 + 4; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l6 = ((((($l9 << (4 & 31)) & 0xFFFFFFFF) + (unpack('V', $__astroPHP_M, $t28)[1])) & 0xFFFFFFFF) + 36) & 0xFFFFFFFF;
$l4 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
do {
do {
$l6 = $l6;
$t29 = (($l6 + 4) & 0xFFFFFFFF); if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l7 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = (((($l7 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t30) { break 1; }
$t31 = ($l7 === 95);
if ($t31) { break 2; }
$t32 = (((($l7 & 2097119) + 4294967231) & 0xFFFFFFFF) < 26);
if ($t32) { break 2; }
} while (false);
$t33 = $l1 + 24; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l6 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = $l4;
if ($t34) { break 3; }
$t35 = ($l6 !== $l10);
if ($t35) { break 3; }
$l6 = 0;
break 4;
} while (false);
$t36 = $l6; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l1 + 24; $t38 = unpack('V', $__astroPHP_M, $t36)[1]; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l1 + 20; $t40 = ((($l9 + $l4) & 0xFFFFFFFF) + 3) & 0xFFFFFFFF; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$l6 = ($l6 + 16) & 0xFFFFFFFF;
$l7 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = $l7;
$t41 = ($l12 !== $l7);
if ($t41) { continue 1; }
break;
}
$l6 = 0;
break 2;
} while (false);
$t42 = $l1 + 16; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l4 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = $l1 + 12; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l7 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = ($l6 < $l10);
if ($t44) { break 2; }
$t45 = ($l6 > $l4);
if ($t45) { break 2; }
do {
$t46 = ($l10 === $l4);
if ($t46) { break 1; }
do {
$t47 = ($l10 === 0);
if ($t47) { break 1; }
$t48 = (($l7 + $l10) & 0xFFFFFFFF); if ($t48 < 0 || $t48 + 1 > $__astroPHP_N) __oob($t48);
$t49 = (__s32((__s8_32(ord($__astroPHP_M[$t48])))) <= __s32(4294967231));
if ($t49) { break 4; }
} while (false);
$t50 = ($l6 === $l4);
if ($t50) { break 1; }
$t51 = (($l7 + $l6) & 0xFFFFFFFF); if ($t51 < 0 || $t51 + 1 > $__astroPHP_N) __oob($t51);
$t52 = (__s32((__s8_32(ord($__astroPHP_M[$t51])))) <= __s32(4294967231));
if ($t52) { break 3; }
} while (false);
$l4 = ($l6 - $l10) & 0xFFFFFFFF;
$l6 = ($l7 + $l10) & 0xFFFFFFFF;
} while (false);
$l4 = $l4;
do {
$l13 = $l6;
$t53 = ($l13 === 0);
if ($t53) { break 1; }
$t54 = $l1 + 20; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l6 = unpack('V', $__astroPHP_M, $t54)[1];
$t55 = ($l6 >= $l5);
if ($t55) { break 1; }
$t56 = $l1 + 4; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l7 = ((unpack('V', $__astroPHP_M, $t56)[1]) + (($l6 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t57 = $l7 + 8; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$t58 = ((unpack('V', $__astroPHP_M, $t57)[1]) !== 61);
if ($t58) { break 1; }
$t59 = $l7 + 4; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l14 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = $l1 + 24; $t61 = $l14; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l1 + 20; $t63 = ($l6 + 1) & 0xFFFFFFFF; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
C1704::f1704(($l3 + 56) & 0xFFFFFFFF, $l1);
$t64 = $l3 + 56; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l7 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = ($l7 === 0);
if ($t65) { break 1; }
$t66 = $l3 + 60; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l5 = unpack('V', $__astroPHP_M, $t66)[1];
do {
$t67 = ($l4 !== 16);
if ($t67) { break 1; }
$t68 = $l13; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
$t69 = (($l13 + 8) & 0xFFFFFFFF); if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
$t70 = (((int)(((((unpack('P', $__astroPHP_M, $t68)[1]) ^ 6875977875043804487) | ((unpack('P', $__astroPHP_M, $t69)[1]) ^ 8751179515808735555)) === 0))) === 0);
if ($t70) { break 1; }
$l6 = 1120584;
break 5;
} while (false);
do {
$t71 = ($l4 !== 2);
if ($t71) { break 1; }
$t72 = $l13; if ($t72 < 0 || $t72 + 2 > $__astroPHP_N) __oob($t72);
$t73 = (((ord($__astroPHP_M[$t72]) | (ord($__astroPHP_M[$t72 + 1]) << 8))) !== 25447);
if ($t73) { break 1; }
$l6 = 1120584;
break 5;
} while (false);
do {
$t74 = ($l4 !== 6);
if ($t74) { break 1; }
$t75 = $l13; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$t76 = (($l13 + 4) & 0xFFFFFFFF); if ($t76 < 0 || $t76 + 2 > $__astroPHP_N) __oob($t76);
$t77 = ((unpack('V', $__astroPHP_M, $t75)[1]) ^ 1769104211) | (((ord($__astroPHP_M[$t76]) | (ord($__astroPHP_M[$t76 + 1]) << 8))) ^ 29808);
if ($t77) { break 1; }
$l6 = 1126128;
break 5;
} while (false);
do {
$t78 = ($l4 !== 2);
if ($t78) { break 1; }
$t79 = $l13; if ($t79 < 0 || $t79 + 2 > $__astroPHP_N) __oob($t79);
$t80 = (((ord($__astroPHP_M[$t79]) | (ord($__astroPHP_M[$t79 + 1]) << 8))) !== 25459);
if ($t80) { break 1; }
$l6 = 1126128;
break 5;
} while (false);
do {
do {
do {
$t81 = ($l4 + 4294967293) & 0xFFFFFFFF;
if ($t81 === 0) { break 2; } elseif ($t81 === 1) { break 8; } elseif ($t81 === 2) { break 8; } elseif ($t81 === 3) { break 8; } elseif ($t81 === 4) { break 8; } elseif ($t81 === 5) { break 8; } elseif ($t81 === 6) { break 8; } elseif ($t81 === 7) { break 8; } elseif ($t81 === 8) { break 8; } elseif ($t81 === 9) { break 8; } elseif ($t81 === 10) { break 8; } elseif ($t81 === 11) { break 8; } elseif ($t81 === 12) { break 8; } elseif ($t81 === 13) { break 8; } elseif ($t81 === 14) { break 1; } else { break 8; }
} while (false);
$t82 = $l13; if ($t82 < 0 || $t82 + 8 > $__astroPHP_N) __oob($t82);
$t83 = (($l13 + 8) & 0xFFFFFFFF); if ($t83 < 0 || $t83 + 8 > $__astroPHP_N) __oob($t83);
$t84 = (($l13 + 16) & 0xFFFFFFFF); if ($t84 < 0 || $t84 + 1 > $__astroPHP_N) __oob($t84);
$t85 = (((((unpack('P', $__astroPHP_M, $t82)[1]) ^ 4998842137558803283) | ((unpack('P', $__astroPHP_M, $t83)[1]) ^ 7957695011081254008)) | ((ord($__astroPHP_M[$t84])) ^ 115)) === 0);
if ($t85) { break 2; }
break 7;
} while (false);
$t86 = $l13; if ($t86 < 0 || $t86 + 2 > $__astroPHP_N) __oob($t86);
$t87 = (($l13 + 2) & 0xFFFFFFFF); if ($t87 < 0 || $t87 + 1 > $__astroPHP_N) __oob($t87);
$t88 = ((((ord($__astroPHP_M[$t86]) | (ord($__astroPHP_M[$t86 + 1]) << 8))) ^ 25459) | ((ord($__astroPHP_M[$t87])) ^ 120)) & 65535;
if ($t88) { break 6; }
} while (false);
C1630::f1630(($l3 + 48) & 0xFFFFFFFF, 1126128, $l7, $l5);
do {
$t89 = $l3 + 48; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$t90 = unpack('V', $__astroPHP_M, $t89)[1];
if ($t90) { break 1; }
$l6 = 1126152;
break 5;
} while (false);
$l9 = 0;
$l6 = 1126152;
$t91 = $l3 + 52; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$t92 = ((unpack('V', $__astroPHP_M, $t91)[1]) === 0);
if ($t92) { break 4; }
$l9 = $l9;
$l6 = 0;
$l12 = $l5;
$l7 = $l7;
$l5 = $l4;
$l4 = $l13;
break 6;
} while (false);
$t93 = $l1 + 24; $t94 = $l10; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l1 + 20; $t96 = $l11; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
C1704::f1704(($l3 + 32) & 0xFFFFFFFF, $l1);
do {
$t97 = $l3 + 32; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$l4 = unpack('V', $__astroPHP_M, $t97)[1];
$t98 = $l4;
if ($t98) { break 1; }
$l9 = 0;
$l6 = 2;
break 6;
} while (false);
$t99 = $l3 + 36; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$l11 = unpack('V', $__astroPHP_M, $t99)[1];
C1630::f1630(($l3 + 24) & 0xFFFFFFFF, 1120584, $l4, $l11);
do {
$t100 = $l3 + 24; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$t101 = ((unpack('V', $__astroPHP_M, $t100)[1]) === 0);
if ($t101) { break 1; }
$t102 = $l3 + 28; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$t103 = ((unpack('V', $__astroPHP_M, $t102)[1]) === 0);
if ($t103) { break 1; }
$l9 = 0;
$l6 = 0;
$l12 = $l11;
$l7 = $l4;
$l5 = 16;
$l4 = 1117161;
break 6;
} while (false);
C1630::f1630(($l3 + 16) & 0xFFFFFFFF, 1128064, $l4, $l11);
do {
$t104 = $l3 + 16; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$t105 = ((unpack('V', $__astroPHP_M, $t104)[1]) === 0);
if ($t105) { break 1; }
$t106 = $l3 + 20; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$t107 = ((unpack('V', $__astroPHP_M, $t106)[1]) === 0);
if ($t107) { break 1; }
$l6 = 0;
$l9 = $l6;
$l6 = $l6;
$l7 = 0;
break 3;
} while (false);
C1630::f1630(($l3 + 8) & 0xFFFFFFFF, 1128296, $l4, $l11);
do {
do {
$t108 = $l3 + 8; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$t109 = ((unpack('V', $__astroPHP_M, $t108)[1]) === 0);
if ($t109) { break 1; }
$t110 = $l3 + 12; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$t111 = unpack('V', $__astroPHP_M, $t110)[1];
if ($t111) { break 2; }
} while (false);
$l9 = 1;
$l6 = 255;
$t112 = $l1 + 56; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$l4 = unpack('V', $__astroPHP_M, $t112)[1];
$t113 = $l1 + 24; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$t114 = C1705::f1705(($l4 + $l10) & 0xFFFFFFFF, ($l4 + (unpack('V', $__astroPHP_M, $t113)[1])) & 0xFFFFFFFF, 1117177, 17);
$l4 = $t114;
break 6;
} while (false);
do {
$t115 = $l1 + 49; if ($t115 < 0 || $t115 + 1 > $__astroPHP_N) __oob($t115);
$t116 = ((ord($__astroPHP_M[$t115])) === 0);
if ($t116) { break 1; }
$l9 = 0;
$l6 = 1;
$l7 = 0;
break 3;
} while (false);
$l9 = 1;
$l6 = 255;
$t117 = $l1 + 56; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$l13 = unpack('V', $__astroPHP_M, $t117)[1];
$t118 = $l1 + 24; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$t119 = C1706::f1706(($l13 + $l10) & 0xFFFFFFFF, ($l13 + (unpack('V', $__astroPHP_M, $t118)[1])) & 0xFFFFFFFF, $l4, $l11);
$l4 = $t119;
break 5;
} while (false);
C1898::f1898($l7, $l4, $l10, $l6, 1117196);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = $l11;
$l4 = $l4;
break 3;
} while (false);
C1630::f1630(($l3 + 40) & 0xFFFFFFFF, $l6, $l7, $l5);
$t120 = $l3 + 40; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$t121 = ((unpack('V', $__astroPHP_M, $t120)[1]) === 0);
if ($t121) { break 1; }
$l9 = 0;
$l6 = 0;
$l12 = $l5;
$l7 = $l7;
$l5 = $l4;
$l4 = $l13;
$t122 = $l3 + 44; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$t123 = unpack('V', $__astroPHP_M, $t122)[1];
if ($t123) { break 2; }
} while (false);
$l9 = 1;
$l6 = 255;
$t124 = $l1 + 56; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$l4 = unpack('V', $__astroPHP_M, $t124)[1];
$t125 = $l1 + 24; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$t126 = C1705::f1705(($l4 + $l14) & 0xFFFFFFFF, ($l4 + (unpack('V', $__astroPHP_M, $t125)[1])) & 0xFFFFFFFF, 1117157, 4);
$l4 = $t126;
} while (false);
$l10 = $l4;
$l11 = $l7;
$l4 = $l6;
$l6 = $l12;
$l7 = $l5;
do {
$t127 = ($l9 === 0);
if ($t127) { break 1; }
$l4 = 255;
} while (false);
$l7 = $l7;
$l6 = $l6;
do {
do {
$l4 = $l4;
$t128 = ($l4 === 255);
if ($t128) { break 1; }
$t129 = ($l4 !== 2);
if ($t129) { break 2; }
break 3;
} while (false);
$t130 = $l0; $t131 = $l10; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$__astroPHP_M[$t130] = chr($t131 & 255); $__astroPHP_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroPHP_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroPHP_M[$t130 + 3] = chr(($t131 >> 24) & 255);
$l4 = 255;
break 3;
} while (false);
$t132 = $l1 + 20; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$l9 = unpack('V', $__astroPHP_M, $t132)[1];
$t133 = $l1 + 8; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$t134 = ($l9 >= (unpack('V', $__astroPHP_M, $t133)[1]));
if ($t134) { break 1; }
$t135 = $l1 + 4; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$l5 = ((unpack('V', $__astroPHP_M, $t135)[1]) + (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t136 = $l5 + 8; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$t137 = ((unpack('V', $__astroPHP_M, $t136)[1]) !== 125);
if ($t137) { break 1; }
$t138 = $l5 + 4; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
$l5 = unpack('V', $__astroPHP_M, $t138)[1];
$t139 = $l1 + 24; $t140 = $l5; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$__astroPHP_M[$t139] = chr($t140 & 255); $__astroPHP_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroPHP_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroPHP_M[$t139 + 3] = chr(($t140 >> 24) & 255);
$t141 = $l1 + 20; $t142 = ($l9 + 1) & 0xFFFFFFFF; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$__astroPHP_M[$t141] = chr($t142 & 255); $__astroPHP_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroPHP_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroPHP_M[$t141 + 3] = chr(($t142 >> 24) & 255);
$t143 = $l1 + 56; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$l1 = unpack('V', $__astroPHP_M, $t143)[1];
$l9 = ($l5 + $l1) & 0xFFFFFFFF;
$l1 = ($l1 + $l2) & 0xFFFFFFFF;
do {
$t144 = $l4 & $l8;
if ($t144) { break 1; }
$t145 = $l0 + 24; $t146 = $l8; if ($t145 < 0 || $t145 + 1 > $__astroPHP_N) __oob($t145);
$__astroPHP_M[$t145] = chr($t146 & 255);
$t147 = $l0 + 20; $t148 = $l6; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$__astroPHP_M[$t147] = chr($t148 & 255); $__astroPHP_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroPHP_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroPHP_M[$t147 + 3] = chr(($t148 >> 24) & 255);
$t149 = $l0 + 16; $t150 = $l11; if ($t149 < 0 || $t149 + 4 > $__astroPHP_N) __oob($t149);
$__astroPHP_M[$t149] = chr($t150 & 255); $__astroPHP_M[$t149 + 1] = chr(($t150 >> 8) & 255); $__astroPHP_M[$t149 + 2] = chr(($t150 >> 16) & 255); $__astroPHP_M[$t149 + 3] = chr(($t150 >> 24) & 255);
$t151 = $l0 + 12; $t152 = $l7; if ($t151 < 0 || $t151 + 4 > $__astroPHP_N) __oob($t151);
$__astroPHP_M[$t151] = chr($t152 & 255); $__astroPHP_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroPHP_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroPHP_M[$t151 + 3] = chr(($t152 >> 24) & 255);
$t153 = $l0 + 8; $t154 = $l10; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$__astroPHP_M[$t153] = chr($t154 & 255); $__astroPHP_M[$t153 + 1] = chr(($t154 >> 8) & 255); $__astroPHP_M[$t153 + 2] = chr(($t154 >> 16) & 255); $__astroPHP_M[$t153 + 3] = chr(($t154 >> 24) & 255);
$t155 = $l0 + 4; $t156 = $l9; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$__astroPHP_M[$t155] = chr($t156 & 255); $__astroPHP_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroPHP_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroPHP_M[$t155 + 3] = chr(($t156 >> 24) & 255);
$t157 = $l0; $t158 = $l1; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$__astroPHP_M[$t157] = chr($t158 & 255); $__astroPHP_M[$t157 + 1] = chr(($t158 >> 8) & 255); $__astroPHP_M[$t157 + 2] = chr(($t158 >> 16) & 255); $__astroPHP_M[$t157 + 3] = chr(($t158 >> 24) & 255);
$l4 = $l4;
break 3;
} while (false);
$t159 = C1707::f1707($l1, $l9, $l10, $l7);
$t160 = $l0; $t161 = $t159; if ($t160 < 0 || $t160 + 4 > $__astroPHP_N) __oob($t160);
$__astroPHP_M[$t160] = chr($t161 & 255); $__astroPHP_M[$t160 + 1] = chr(($t161 >> 8) & 255); $__astroPHP_M[$t160 + 2] = chr(($t161 >> 16) & 255); $__astroPHP_M[$t160 + 3] = chr(($t161 >> 24) & 255);
$l4 = 255;
break 2;
} while (false);
$t162 = $l1 + 56; if ($t162 < 0 || $t162 + 4 > $__astroPHP_N) __oob($t162);
$l4 = unpack('V', $__astroPHP_M, $t162)[1];
$t163 = $l1 + 24; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$t164 = C1656::f1656(($l4 + $l2) & 0xFFFFFFFF, ($l4 + (unpack('V', $__astroPHP_M, $t163)[1])) & 0xFFFFFFFF, 1117134, 23);
$t165 = $l0; $t166 = $t164; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$__astroPHP_M[$t165] = chr($t166 & 255); $__astroPHP_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroPHP_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroPHP_M[$t165 + 3] = chr(($t166 >> 24) & 255);
$l4 = 255;
} while (false);
$t167 = $l0 + 25; $t168 = $l4; if ($t167 < 0 || $t167 + 1 > $__astroPHP_N) __oob($t167);
$__astroPHP_M[$t167] = chr($t168 & 255);
$__astroPHP_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
