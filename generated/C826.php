<?php
namespace AstroPHP\Internal\Generated;
final class C826 {
public static function f826($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l1 !== $l2);
if ($t2) { break 1; }
$s0 = 0;
return $s0;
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
$t3 = $l1; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l3 = ord($__astroPHP_M[$t3]);
$t4 = ($l3 + 4294967173) & 0xFFFFFFFF;
if ($t4 === 0) { break 4; } elseif ($t4 === 1) { break 2; } elseif ($t4 === 2) { break 10; } else { break 1; }
} while (false);
$t5 = ($l3 === 60);
if ($t5) { break 2; }
} while (false);
$t6 = $l0 + 221; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = ord($__astroPHP_M[$t6]);
if ($t7) { break 7; }
$t8 = $l0 + 60; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l4 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l0 + 56; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l2 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = ($l4 >= $l2);
if ($t10) { break 4; }
$l3 = $l2;
break 5;
} while (false);
do {
$t11 = ((($l2 - $l1) & 0xFFFFFFFF) < 2);
if ($t11) { break 1; }
$t12 = $l1 + 1; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l2 = ord($__astroPHP_M[$t12]);
$t13 = ((((($l2 & 223) + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t13) { break 1; }
do {
$l2 = ($l2 + 4294967263) & 0xFFFFFFFF;
$t14 = ($l2 > 29);
if ($t14) { break 1; }
$t15 = ((1 << ($l2 & 31)) & 0xFFFFFFFF) & 536887297;
if ($t15) { break 2; }
} while (false);
$t16 = C854::f854($l0);
$s0 = 167;
return $s0;
} while (false);
$t17 = $l1; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$t18 = (__s32((__s8_32(ord($__astroPHP_M[$t17])))) > __s32(4294967295));
if ($t18) { break 2; }
$t19 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
$s0 = 107;
return $s0;
} while (false);
do {
$t20 = $l0 + 221; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$t21 = ord($__astroPHP_M[$t20]);
if ($t21) { break 1; }
do {
$t22 = $l1; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$t23 = (__s32((__s8_32(ord($__astroPHP_M[$t22])))) > __s32(4294967295));
if ($t23) { break 1; }
$t24 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
$s0 = 109;
return $s0;
} while (false);
$t25 = $l0 + 56; $t26 = ($l1 + 1) & 0xFFFFFFFF; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$s0 = 109;
return $s0;
} while (false);
$l3 = $l1;
do {
do {
$t27 = $l0 + 60; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l5 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = ($l5 < $l1);
if ($t28) { break 1; }
$l6 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l6;
$l7 = ($l4 + 32) & 0xFFFFFFFF;
$l3 = 0;
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l3;
$l3 = ($l4 + $l6) & 0xFFFFFFFF;
$t29 = $l3; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$t30 = (ord($__astroPHP_M[$t29])) + 1099648; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$t31 = ord($__astroPHP_M[$t30]);
if ($t31) { break 2; }
$t32 = (($l3 + 1) & 0xFFFFFFFF); if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$t33 = (ord($__astroPHP_M[$t32])) + 1099648; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$t34 = ord($__astroPHP_M[$t33]);
if ($t34) { break 5; }
$t35 = (($l3 + 2) & 0xFFFFFFFF); if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$t36 = (ord($__astroPHP_M[$t35])) + 1099648; if ($t36 < 0 || $t36 + 1 > $__astroPHP_N) __oob($t36);
$t37 = ord($__astroPHP_M[$t36]);
if ($t37) { break 4; }
$t38 = (($l3 + 3) & 0xFFFFFFFF); if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$t39 = (ord($__astroPHP_M[$t38])) + 1099648; if ($t39 < 0 || $t39 + 1 > $__astroPHP_N) __oob($t39);
$t40 = ord($__astroPHP_M[$t39]);
if ($t40) { break 3; }
$l6 = ($l6 + 4) & 0xFFFFFFFF;
$l3 = $l6;
$t41 = ($l6 === 32);
if ($t41) { break 6; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = $l4;
$l3 = $l6;
break 7;
} while (false);
$l2 = $l4;
$l3 = ($l6 + 3) & 0xFFFFFFFF;
break 6;
} while (false);
$l2 = $l4;
$l3 = ($l6 + 2) & 0xFFFFFFFF;
break 5;
} while (false);
$l2 = $l4;
$l3 = ($l6 + 1) & 0xFFFFFFFF;
break 4;
} while (false);
$l3 = $l7;
$l6 = $l7;
$t42 = ($l5 >= $l7);
if ($t42) { continue 1; }
break;
}
} while (false);
do {
$l3 = $l3;
$t43 = ($l3 === $l2);
if ($t43) { break 1; }
$l6 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l6;
$t44 = (($l3 + $l6) & 0xFFFFFFFF); if ($t44 < 0 || $t44 + 1 > $__astroPHP_N) __oob($t44);
$t45 = (ord($__astroPHP_M[$t44])) + 1099648; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$t46 = ord($__astroPHP_M[$t45]);
if ($t46) { break 2; }
$l4 = ($l6 + 1) & 0xFFFFFFFF;
$l6 = $l4;
$t47 = ((($l3 + $l4) & 0xFFFFFFFF) === $l2);
if ($t47) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = $l3;
$l3 = $l6;
break 2;
} while (false);
$t48 = $l0 + 56; $t49 = $l2; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$s0 = (($l2 > $l1)) ? 4294967207 : 0;
return $s0;
} while (false);
$l2 = ($l2 + $l3) & 0xFFFFFFFF;
$t50 = $l0 + 56; $t51 = $l2; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$s0 = (($l2 > $l1)) ? 4294967207 : 0;
return $s0;
} while (false);
$t52 = $l0 + 56; $t53 = ($l1 + 1) & 0xFFFFFFFF; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$s0 = 107;
return $s0;
} while (false);
$l2 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l2;
$l5 = ($l6 + 32) & 0xFFFFFFFF;
$l2 = 0;
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l2;
$l2 = ($l6 + $l3) & 0xFFFFFFFF;
$t54 = $l2; if ($t54 < 0 || $t54 + 1 > $__astroPHP_N) __oob($t54);
$t55 = (ord($__astroPHP_M[$t54])) + 1099136; if ($t55 < 0 || $t55 + 1 > $__astroPHP_N) __oob($t55);
$t56 = ord($__astroPHP_M[$t55]);
if ($t56) { break 2; }
$t57 = (($l2 + 1) & 0xFFFFFFFF); if ($t57 < 0 || $t57 + 1 > $__astroPHP_N) __oob($t57);
$t58 = (ord($__astroPHP_M[$t57])) + 1099136; if ($t58 < 0 || $t58 + 1 > $__astroPHP_N) __oob($t58);
$t59 = ord($__astroPHP_M[$t58]);
if ($t59) { break 5; }
$t60 = (($l2 + 2) & 0xFFFFFFFF); if ($t60 < 0 || $t60 + 1 > $__astroPHP_N) __oob($t60);
$t61 = (ord($__astroPHP_M[$t60])) + 1099136; if ($t61 < 0 || $t61 + 1 > $__astroPHP_N) __oob($t61);
$t62 = ord($__astroPHP_M[$t61]);
if ($t62) { break 4; }
$t63 = (($l2 + 3) & 0xFFFFFFFF); if ($t63 < 0 || $t63 + 1 > $__astroPHP_N) __oob($t63);
$t64 = (ord($__astroPHP_M[$t63])) + 1099136; if ($t64 < 0 || $t64 + 1 > $__astroPHP_N) __oob($t64);
$t65 = ord($__astroPHP_M[$t64]);
if ($t65) { break 3; }
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$l2 = $l3;
$t66 = ($l3 === 32);
if ($t66) { break 6; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = $l6;
$l2 = $l3;
break 7;
} while (false);
$l1 = $l6;
$l2 = ($l3 + 3) & 0xFFFFFFFF;
break 6;
} while (false);
$l1 = $l6;
$l2 = ($l3 + 2) & 0xFFFFFFFF;
break 5;
} while (false);
$l1 = $l6;
$l2 = ($l3 + 1) & 0xFFFFFFFF;
break 4;
} while (false);
$l3 = $l5;
$l2 = $l5;
$t67 = ($l4 >= $l5);
if ($t67) { continue 1; }
break;
}
} while (false);
do {
$l2 = $l3;
$t68 = $l0 + 52; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l4 = unpack('V', $__astroPHP_M, $t68)[1];
$t69 = ($l2 === $l4);
if ($t69) { break 1; }
$l3 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
$t70 = (($l2 + $l3) & 0xFFFFFFFF); if ($t70 < 0 || $t70 + 1 > $__astroPHP_N) __oob($t70);
$t71 = (ord($__astroPHP_M[$t70])) + 1099136; if ($t71 < 0 || $t71 + 1 > $__astroPHP_N) __oob($t71);
$t72 = ord($__astroPHP_M[$t71]);
if ($t72) { break 2; }
$l6 = ($l3 + 1) & 0xFFFFFFFF;
$l3 = $l6;
$t73 = ((($l2 + $l6) & 0xFFFFFFFF) === $l4);
if ($t73) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = $l2;
$l2 = $l3;
break 2;
} while (false);
$t74 = $l0 + 56; $t75 = $l4; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$s0 = (($l4 > $l1)) ? 4294967207 : 0;
return $s0;
} while (false);
$t76 = $l0 + 56; $t77 = ($l1 + $l2) & 0xFFFFFFFF; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$s0 = 167;
return $s0;
} while (false);
$l3 = $l1;
do {
do {
$t78 = $l0 + 60; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$l5 = unpack('V', $__astroPHP_M, $t78)[1];
$t79 = ($l5 < $l1);
if ($t79) { break 1; }
$l6 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l6;
$l7 = ($l4 + 32) & 0xFFFFFFFF;
$l3 = 0;
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l3;
$l3 = ($l4 + $l6) & 0xFFFFFFFF;
$t80 = $l3; if ($t80 < 0 || $t80 + 1 > $__astroPHP_N) __oob($t80);
$t81 = (ord($__astroPHP_M[$t80])) + 1099648; if ($t81 < 0 || $t81 + 1 > $__astroPHP_N) __oob($t81);
$t82 = ord($__astroPHP_M[$t81]);
if ($t82) { break 2; }
$t83 = (($l3 + 1) & 0xFFFFFFFF); if ($t83 < 0 || $t83 + 1 > $__astroPHP_N) __oob($t83);
$t84 = (ord($__astroPHP_M[$t83])) + 1099648; if ($t84 < 0 || $t84 + 1 > $__astroPHP_N) __oob($t84);
$t85 = ord($__astroPHP_M[$t84]);
if ($t85) { break 5; }
$t86 = (($l3 + 2) & 0xFFFFFFFF); if ($t86 < 0 || $t86 + 1 > $__astroPHP_N) __oob($t86);
$t87 = (ord($__astroPHP_M[$t86])) + 1099648; if ($t87 < 0 || $t87 + 1 > $__astroPHP_N) __oob($t87);
$t88 = ord($__astroPHP_M[$t87]);
if ($t88) { break 4; }
$t89 = (($l3 + 3) & 0xFFFFFFFF); if ($t89 < 0 || $t89 + 1 > $__astroPHP_N) __oob($t89);
$t90 = (ord($__astroPHP_M[$t89])) + 1099648; if ($t90 < 0 || $t90 + 1 > $__astroPHP_N) __oob($t90);
$t91 = ord($__astroPHP_M[$t90]);
if ($t91) { break 3; }
$l6 = ($l6 + 4) & 0xFFFFFFFF;
$l3 = $l6;
$t92 = ($l6 === 32);
if ($t92) { break 6; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = $l4;
$l3 = $l6;
break 7;
} while (false);
$l2 = $l4;
$l3 = ($l6 + 3) & 0xFFFFFFFF;
break 6;
} while (false);
$l2 = $l4;
$l3 = ($l6 + 2) & 0xFFFFFFFF;
break 5;
} while (false);
$l2 = $l4;
$l3 = ($l6 + 1) & 0xFFFFFFFF;
break 4;
} while (false);
$l3 = $l7;
$l6 = $l7;
$t93 = ($l5 >= $l7);
if ($t93) { continue 1; }
break;
}
} while (false);
do {
$l3 = $l3;
$t94 = ($l3 === $l2);
if ($t94) { break 1; }
$l6 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l6;
$t95 = (($l3 + $l6) & 0xFFFFFFFF); if ($t95 < 0 || $t95 + 1 > $__astroPHP_N) __oob($t95);
$t96 = (ord($__astroPHP_M[$t95])) + 1099648; if ($t96 < 0 || $t96 + 1 > $__astroPHP_N) __oob($t96);
$t97 = ord($__astroPHP_M[$t96]);
if ($t97) { break 2; }
$l4 = ($l6 + 1) & 0xFFFFFFFF;
$l6 = $l4;
$t98 = ((($l3 + $l4) & 0xFFFFFFFF) === $l2);
if ($t98) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = $l3;
$l3 = $l6;
break 2;
} while (false);
$t99 = $l0 + 56; $t100 = $l2; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$s0 = (($l2 > $l1)) ? 4294967207 : 0;
return $s0;
} while (false);
$l2 = ($l2 + $l3) & 0xFFFFFFFF;
$t101 = $l0 + 56; $t102 = $l2; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255); $__astroPHP_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroPHP_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroPHP_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$s0 = (($l2 > $l1)) ? 4294967207 : 0;
return $s0;
} while (false);
do {
$t103 = $l0 + 221; if ($t103 < 0 || $t103 + 1 > $__astroPHP_N) __oob($t103);
$t104 = ord($__astroPHP_M[$t103]);
if ($t104) { break 1; }
do {
$t105 = $l1; if ($t105 < 0 || $t105 + 1 > $__astroPHP_N) __oob($t105);
$t106 = (__s32((__s8_32(ord($__astroPHP_M[$t105])))) > __s32(4294967295));
if ($t106) { break 1; }
$t107 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
$s0 = 132;
return $s0;
} while (false);
$t108 = $l0 + 56; $t109 = ($l1 + 1) & 0xFFFFFFFF; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$s0 = 132;
return $s0;
} while (false);
$l3 = $l1;
do {
do {
$t110 = $l0 + 60; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$l5 = unpack('V', $__astroPHP_M, $t110)[1];
$t111 = ($l5 < $l1);
if ($t111) { break 1; }
$l6 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l6;
$l7 = ($l4 + 32) & 0xFFFFFFFF;
$l3 = 0;
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l3;
$l3 = ($l4 + $l6) & 0xFFFFFFFF;
$t112 = $l3; if ($t112 < 0 || $t112 + 1 > $__astroPHP_N) __oob($t112);
$t113 = (ord($__astroPHP_M[$t112])) + 1099648; if ($t113 < 0 || $t113 + 1 > $__astroPHP_N) __oob($t113);
$t114 = ord($__astroPHP_M[$t113]);
if ($t114) { break 2; }
$t115 = (($l3 + 1) & 0xFFFFFFFF); if ($t115 < 0 || $t115 + 1 > $__astroPHP_N) __oob($t115);
$t116 = (ord($__astroPHP_M[$t115])) + 1099648; if ($t116 < 0 || $t116 + 1 > $__astroPHP_N) __oob($t116);
$t117 = ord($__astroPHP_M[$t116]);
if ($t117) { break 5; }
$t118 = (($l3 + 2) & 0xFFFFFFFF); if ($t118 < 0 || $t118 + 1 > $__astroPHP_N) __oob($t118);
$t119 = (ord($__astroPHP_M[$t118])) + 1099648; if ($t119 < 0 || $t119 + 1 > $__astroPHP_N) __oob($t119);
$t120 = ord($__astroPHP_M[$t119]);
if ($t120) { break 4; }
$t121 = (($l3 + 3) & 0xFFFFFFFF); if ($t121 < 0 || $t121 + 1 > $__astroPHP_N) __oob($t121);
$t122 = (ord($__astroPHP_M[$t121])) + 1099648; if ($t122 < 0 || $t122 + 1 > $__astroPHP_N) __oob($t122);
$t123 = ord($__astroPHP_M[$t122]);
if ($t123) { break 3; }
$l6 = ($l6 + 4) & 0xFFFFFFFF;
$l3 = $l6;
$t124 = ($l6 === 32);
if ($t124) { break 6; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = $l4;
$l3 = $l6;
break 7;
} while (false);
$l2 = $l4;
$l3 = ($l6 + 3) & 0xFFFFFFFF;
break 6;
} while (false);
$l2 = $l4;
$l3 = ($l6 + 2) & 0xFFFFFFFF;
break 5;
} while (false);
$l2 = $l4;
$l3 = ($l6 + 1) & 0xFFFFFFFF;
break 4;
} while (false);
$l3 = $l7;
$l6 = $l7;
$t125 = ($l5 >= $l7);
if ($t125) { continue 1; }
break;
}
} while (false);
do {
$l3 = $l3;
$t126 = ($l3 === $l2);
if ($t126) { break 1; }
$l6 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l6;
$t127 = (($l3 + $l6) & 0xFFFFFFFF); if ($t127 < 0 || $t127 + 1 > $__astroPHP_N) __oob($t127);
$t128 = (ord($__astroPHP_M[$t127])) + 1099648; if ($t128 < 0 || $t128 + 1 > $__astroPHP_N) __oob($t128);
$t129 = ord($__astroPHP_M[$t128]);
if ($t129) { break 2; }
$l4 = ($l6 + 1) & 0xFFFFFFFF;
$l6 = $l4;
$t130 = ((($l3 + $l4) & 0xFFFFFFFF) === $l2);
if ($t130) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = $l3;
$l3 = $l6;
break 2;
} while (false);
$t131 = $l0 + 56; $t132 = $l2; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$__astroPHP_M[$t131] = chr($t132 & 255); $__astroPHP_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroPHP_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroPHP_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$s0 = (($l2 > $l1)) ? 4294967207 : 0;
return $s0;
} while (false);
$l2 = ($l2 + $l3) & 0xFFFFFFFF;
$t133 = $l0 + 56; $t134 = $l2; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$__astroPHP_M[$t133] = chr($t134 & 255); $__astroPHP_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroPHP_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroPHP_M[$t133 + 3] = chr(($t134 >> 24) & 255);
return (($l2 > $l1)) ? 4294967207 : 0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
