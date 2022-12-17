# Solution to https://adventofcode.com/2022/day/23
with open('data.txt') as f:
    elfos = set()
    for i, line in enumerate(f.readlines()):
        line = line.strip()
        for j, c in enumerate(line):
            if c == '#':
                elfos.add((j,i))

directions = [ (0, -1), (0, +1), (-1, 0), (+1, 0) ]

round = 0
while True:
    round += 1
    proposals = {}
    for x,y in elfos:
        vecinos = [
            (x-1, y-1),
            (x,y-1),
            (x+1, y-1),
            (x+1, y),
            (x+1, y+1),
            (x, y+1),
            (x-1,y+1),
            (x-1, y)
        ]

        for ppx,ppy in vecinos:
            if (ppx, ppy) in elfos:
                for dx, dy in directions:
                    propose_move = True
                    for px, py in vecinos:
                        print('dx: ', dx, ', dy: ', dy)
                        if (dx == 0 and py - y == dy) or (dy == 0 and px -x == dx):
                            if (px, py) in elfos:
                                propose_move = False
                                break
                    if propose_move:
                        if (x+dx, y+dy) in proposals:
                            proposals[(x+dx, y+dy)] = None
                        else:
                            proposals[(x+dx, y+dy)] = (x,y)
                        break
                # an elf can move only in one direction!
                break

    if not proposals:
        break
    for (px, py), elf in proposals.items():
        if elf:
            elfos.remove(elf)
            elfos.add((px, py))
    
    min_x = min([x for x,y in elfos])
    max_x = max([x for x,y in elfos])
    min_y = min([y for x,y in elfos])
    max_y = max([y for x,y in elfos])

    directions = directions[1:] + directions[:1]
    #sorted(elfos)
    print('round ', round)
    for x,y in elfos:
       print(x, y)

    if round == 10:
        print('part 1:', (max_x - min_x + 1) * (max_y - min_y + 1) - len(elfos))
        print((max_x), ' ', (min_x), ', ', max_y, ' ', min_y)

print('part 2:', round)