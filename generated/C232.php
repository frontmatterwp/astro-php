<?php
namespace AstroPHP\Internal\Generated;
final class C232 {
public static function f232($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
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
$l1 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
do {
do {
do {
do {
do {
$t0 = $l0 + 312; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = unpack('V', $__astroPHP_M, $t0)[1];
if ($t1) { break 1; }
$t2 = $l0 + 288; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$l9 = unpack('P', $__astroPHP_M, $t2)[1];
do {
$t3 = $l0 + 296; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$t4 = (((((unpack('P', $__astroPHP_M, $t3)[1]) & 0xFFFFFFFF)) & 255) + 4294967189) & 0xFFFFFFFF;
if ($t4 === 0) { break 5; } elseif ($t4 === 1) { break 2; } elseif ($t4 === 2) { break 2; } elseif ($t4 === 3) { break 2; } elseif ($t4 === 4) { break 1; } elseif ($t4 === 5) { break 2; } elseif ($t4 === 6) { break 2; } elseif ($t4 === 7) { break 2; } elseif ($t4 === 8) { break 2; } elseif ($t4 === 9) { break 2; } elseif ($t4 === 10) { break 2; } elseif ($t4 === 11) { break 2; } elseif ($t4 === 12) { break 2; } elseif ($t4 === 13) { break 2; } elseif ($t4 === 14) { break 2; } elseif ($t4 === 15) { break 2; } elseif ($t4 === 16) { break 2; } elseif ($t4 === 17) { break 2; } elseif ($t4 === 18) { break 2; } elseif ($t4 === 19) { break 2; } elseif ($t4 === 20) { break 2; } elseif ($t4 === 21) { break 2; } elseif ($t4 === 22) { break 2; } elseif ($t4 === 23) { break 2; } elseif ($t4 === 24) { break 2; } elseif ($t4 === 25) { break 2; } elseif ($t4 === 26) { break 2; } elseif ($t4 === 27) { break 2; } elseif ($t4 === 28) { break 1; } elseif ($t4 === 29) { break 3; } else { break 2; }
} while (false);
C470::f470($l1, $l0, 2);
$t5 = $l1; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l10 = unpack('P', $__astroPHP_M, $t5)[1];
$t6 = $l1 + 8; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l11 = unpack('P', $__astroPHP_M, $t6)[1];
break 3;
} while (false);
$t7 = C140::f140($l0);
$l0 = $t7;
break 4;
} while (false);
C470::f470($l1, $l0, 3);
$t8 = $l1; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l10 = unpack('P', $__astroPHP_M, $t8)[1];
$t9 = $l1 + 8; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l11 = unpack('P', $__astroPHP_M, $t9)[1];
} while (false);
$t10 = $l0 + 288; $t11 = $l10; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l0 + 296; $t13 = $l11; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
} while (false);
$t14 = $l0 + 288; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$l10 = unpack('P', $__astroPHP_M, $t14)[1];
$l2 = ((__shru64($l10, 32)) & 0xFFFFFFFF);
$l3 = ($l10 & 0xFFFFFFFF);
do {
$t15 = $l0 + 296; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$t16 = ((ord($__astroPHP_M[$t15])) === 107);
if ($t16) { break 1; }
C149::f149($l0, 107);
} while (false);
$t17 = $l0 + 292; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l0 + 548; $t19 = unpack('V', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
C151::f151($l1, $l0);
$t20 = $l1; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$l10 = unpack('P', $__astroPHP_M, $t20)[1];
$t21 = $l1 + 8; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l0 + 296; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$t24 = $l0 + 288; $t25 = $l10; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
C183::f183($l1, $l0, 130, 100, $l3, $l2);
$t26 = $l1 + 8; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$l12 = unpack('P', $__astroPHP_M, $t26)[1];
$t27 = $l1 + 4; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l2 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = $l1; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l4 = unpack('V', $__astroPHP_M, $t28)[1];
$l3 = 0;
do {
$t29 = $l0 + 312; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = unpack('V', $__astroPHP_M, $t29)[1];
if ($t30) { break 1; }
$t31 = $l0 + 296; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$l5 = ord($__astroPHP_M[$t31]);
$l3 = $l5;
$t32 = ($l5 !== 130);
if ($t32) { break 1; }
C566::f566($l1, $l0);
$t33 = $l1; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$l10 = unpack('P', $__astroPHP_M, $t33)[1];
$t34 = $l1 + 8; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$l11 = unpack('P', $__astroPHP_M, $t34)[1];
$t35 = $l0 + 296; $t36 = $l11; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
$t37 = $l0 + 288; $t38 = $l10; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
__st64($__astroPHP_M, $t37, $t38);
$l3 = ($l11 & 0xFFFFFFFF);
} while (false);
do {
do {
$t39 = (($l3 & 255) === 106);
if ($t39) { break 1; }
do {
$t40 = $l0 + 312; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = unpack('V', $__astroPHP_M, $t40)[1];
if ($t41) { break 1; }
do {
do {
do {
$t42 = $l0 + 296; if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$t43 = ((ord($__astroPHP_M[$t42])) + 4294967159) & 0xFFFFFFFF;
if ($t43 === 0) { break 1; } elseif ($t43 === 1) { break 2; } else { break 4; }
} while (false);
C471::f471($l1, $l0, 2);
$t44 = $l1; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
$l10 = unpack('P', $__astroPHP_M, $t44)[1];
$t45 = $l1 + 8; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
$l11 = unpack('P', $__astroPHP_M, $t45)[1];
break 2;
} while (false);
C471::f471($l1, $l0, 3);
$t46 = $l1; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
$l10 = unpack('P', $__astroPHP_M, $t46)[1];
$t47 = $l1 + 8; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$l11 = unpack('P', $__astroPHP_M, $t47)[1];
} while (false);
$t48 = $l0 + 288; $t49 = $l10; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
__st64($__astroPHP_M, $t48, $t49);
$t50 = $l0 + 296; $t51 = $l11; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
__st64($__astroPHP_M, $t50, $t51);
} while (false);
do {
$t52 = $l0 + 296; if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$t53 = ((ord($__astroPHP_M[$t52])) === 130);
if ($t53) { break 1; }
C149::f149($l0, 130);
} while (false);
$t54 = $l0 + 292; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = $l0 + 548; $t56 = unpack('V', $__astroPHP_M, $t54)[1]; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
C151::f151($l1, $l0);
$t57 = $l1; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
$l11 = unpack('P', $__astroPHP_M, $t57)[1];
$t58 = $l1 + 8; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
$l10 = unpack('P', $__astroPHP_M, $t58)[1];
$t59 = $l0 + 296; $t60 = $l10; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
__st64($__astroPHP_M, $t59, $t60);
$t61 = $l0 + 288; $t62 = $l11; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
__st64($__astroPHP_M, $t61, $t62);
do {
do {
do {
$t63 = (((($l10 & 0xFFFFFFFF)) & 255) + 4294967189) & 0xFFFFFFFF;
if ($t63 === 0) { break 2; } elseif ($t63 === 1) { break 1; } elseif ($t63 === 2) { break 1; } elseif ($t63 === 3) { break 3; } elseif ($t63 === 4) { break 1; } elseif ($t63 === 5) { break 2; } elseif ($t63 === 6) { break 1; } elseif ($t63 === 7) { break 1; } elseif ($t63 === 8) { break 1; } elseif ($t63 === 9) { break 1; } elseif ($t63 === 10) { break 1; } elseif ($t63 === 11) { break 1; } elseif ($t63 === 12) { break 1; } elseif ($t63 === 13) { break 1; } elseif ($t63 === 14) { break 1; } elseif ($t63 === 15) { break 1; } elseif ($t63 === 16) { break 2; } elseif ($t63 === 17) { break 1; } elseif ($t63 === 18) { break 1; } elseif ($t63 === 19) { break 1; } elseif ($t63 === 20) { break 1; } elseif ($t63 === 21) { break 1; } elseif ($t63 === 22) { break 1; } elseif ($t63 === 23) { break 2; } elseif ($t63 === 24) { break 1; } elseif ($t63 === 25) { break 1; } elseif ($t63 === 26) { break 1; } elseif ($t63 === 27) { break 1; } elseif ($t63 === 28) { break 1; } elseif ($t63 === 29) { break 1; } elseif ($t63 === 30) { break 1; } elseif ($t63 === 31) { break 1; } elseif ($t63 === 32) { break 1; } elseif ($t63 === 33) { break 1; } elseif ($t63 === 34) { break 1; } elseif ($t63 === 35) { break 1; } elseif ($t63 === 36) { break 1; } elseif ($t63 === 37) { break 1; } elseif ($t63 === 38) { break 1; } elseif ($t63 === 39) { break 1; } elseif ($t63 === 40) { break 1; } elseif ($t63 === 41) { break 1; } elseif ($t63 === 42) { break 1; } elseif ($t63 === 43) { break 1; } elseif ($t63 === 44) { break 1; } elseif ($t63 === 45) { break 1; } elseif ($t63 === 46) { break 1; } elseif ($t63 === 47) { break 1; } elseif ($t63 === 48) { break 1; } elseif ($t63 === 49) { break 1; } elseif ($t63 === 50) { break 1; } elseif ($t63 === 51) { break 1; } elseif ($t63 === 52) { break 1; } elseif ($t63 === 53) { break 1; } elseif ($t63 === 54) { break 1; } elseif ($t63 === 55) { break 3; } elseif ($t63 === 56) { break 3; } else { break 1; }
} while (false);
$t64 = (($l10 & 256) !== 0);
if ($t64) { break 2; }
$t65 = C764::f764($l0);
$t66 = $t65;
if ($t66) { break 2; }
$t67 = C787::f787($l0);
$t68 = ($t67 === 0);
if ($t68) { break 2; }
} while (false);
$t69 = C140::f140($l0);
$l0 = $t69;
break 4;
} while (false);
$l3 = ($l9 & 0xFFFFFFFF);
$t70 = $l0 + 548; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l5 = unpack('V', $__astroPHP_M, $t70)[1];
do {
$t71 = $l2;
if ($t71) { break 1; }
$t72 = C791::f791($l3, $l5);
$l6 = $t72;
do {
$t73 = $l0 + 328; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l7 = unpack('V', $__astroPHP_M, $t73)[1];
$t74 = $l0 + 320; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$t75 = ($l7 !== (unpack('V', $__astroPHP_M, $t74)[1]));
if ($t75) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t76 = $l0 + 324; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$t77 = (((unpack('V', $__astroPHP_M, $t76)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t78 = $l6; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroPHP_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroPHP_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l0 + 328; $t80 = ($l7 + 1) & 0xFFFFFFFF; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255); $__astroPHP_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroPHP_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroPHP_M[$t79 + 3] = chr(($t80 >> 24) & 255);
} while (false);
do {
do {
$t81 = $l0 + 544; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l8 = unpack('V', $__astroPHP_M, $t81)[1];
$t82 = $l8 + 8; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l7 = unpack('V', $__astroPHP_M, $t82)[1];
$t83 = $l7 + 16; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l6 = unpack('V', $__astroPHP_M, $t83)[1];
$t84 = ($l6 >= 28);
if ($t84) { break 1; }
$l0 = 0;
break 2;
} while (false);
$l0 = 0;
$l6 = (($l6 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t85 = $l7; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$t86 = ($l6 < (unpack('V', $__astroPHP_M, $t85)[1]));
if ($t86) { break 1; }
$t87 = $l7 + 16; $t88 = $l6; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255); $__astroPHP_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroPHP_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroPHP_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$l0 = $l6;
} while (false);
$l7 = $l0;
$l0 = $l7;
do {
$t89 = $l7;
if ($t89) { break 1; }
$t90 = C1786::f1786($l8, 4, 28);
$l0 = $t90;
} while (false);
$l0 = $l0;
$t91 = ($l0 === 0);
if ($t91) { break 2; }
$t92 = $l0 + 24; $t93 = 4294967295; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l0 + 16; $t95 = $l12; if ($t94 < 0 || $t94 + 8 > $__astroPHP_N) __oob($t94);
__st64($__astroPHP_M, $t94, $t95);
$t96 = $l0 + 12; $t97 = $l2; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l0 + 8; $t99 = $l4; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255); $__astroPHP_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroPHP_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroPHP_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l0 + 4; $t101 = $l5; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255); $__astroPHP_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroPHP_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroPHP_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l0; $t103 = $l3; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$l0 = $l0;
break 3;
} while (false);
$t104 = C140::f140($l0);
$l0 = $t104;
break 2;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l1 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
